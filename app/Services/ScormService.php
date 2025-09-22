<?php

namespace App\Services;

use App\Models\ScormPackage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class ScormService
{
    /**
     * Process an uploaded SCORM package.
     */
    public function processScormPackage(UploadedFile $file, int $courseId): ScormPackage
    {
        Log::info('ScormService: Starting package processing', [
            'file_name' => $file->getClientOriginalName(),
            'course_id' => $courseId
        ]);

        $fileName = time().'_'.$file->getClientOriginalName();
        $filePath = $file->storeAs('scorm/packages', $fileName, 'public');

        Log::info('ScormService: File stored', ['file_path' => $filePath]);

        $scormPackage = ScormPackage::create([
            'course_id' => $courseId,
            'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
            'file_path' => $filePath,
            'identifier' => uniqid('scorm_'), // Identificatore temporaneo, sarà aggiornato dal manifest
            'status' => 'processing',
        ]);

        Log::info('ScormService: Package record created', ['package_id' => $scormPackage->id]);

        try {
            $this->extractAndParsePackage($scormPackage);
            Log::info('ScormService: Package processed successfully', ['package_id' => $scormPackage->id]);
        } catch (\Exception $e) {
            Log::error('ScormService: Package processing failed', [
                'package_id' => $scormPackage->id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            $scormPackage->update([
                'status' => 'error',
                'error_message' => $e->getMessage(),
            ]);
        }

        return $scormPackage;
    }

    /**
     * Extract and parse the SCORM package.
     */
    protected function extractAndParsePackage(ScormPackage $scormPackage): void
    {
        $zipPath = Storage::disk('public')->path($scormPackage->file_path);
        $extractPath = 'scorm/extracted/'.$scormPackage->id;
        $extractFullPath = Storage::disk('public')->path($extractPath);

        // Create extraction directory
        if (! file_exists($extractFullPath)) {
            mkdir($extractFullPath, 0755, true);
        }

        // Extract ZIP file
        $zip = new ZipArchive;
        if ($zip->open($zipPath) === true) {
            $zip->extractTo($extractFullPath);
            $zip->close();
        } else {
            throw new \Exception('Failed to extract SCORM package');
        }

        // Parse manifest
        $manifestPath = $extractFullPath.'/imsmanifest.xml';
        $csfPath = $extractFullPath.'/CSF.xml';
        
        if (file_exists($manifestPath)) {
            // Standard SCORM package
            $manifestData = $this->parseManifest($manifestPath);
        } elseif (file_exists($csfPath)) {
            // CSF format - try to convert or handle differently
            throw new \Exception('File CSF.xml rilevato. Questo sembra essere un pacchetto in formato CSF, non SCORM standard. Per favore converti il contenuto in formato SCORM 1.2 o 2004 standard.');
        } else {
            // List files to help debug
            $files = scandir($extractFullPath);
            $fileList = implode(', ', array_filter($files, fn($f) => $f !== '.' && $f !== '..'));
            throw new \Exception("imsmanifest.xml non trovato nel pacchetto SCORM. File presenti: " . $fileList . ". Assicurati che il file sia un pacchetto SCORM valido.");
        }

        $scormPackage->update([
            'extracted_path' => $extractPath,
            'manifest_data' => $manifestData,
            'sco_data' => $this->extractScoData($manifestData),
            'entry_point' => $this->findEntryPoint($manifestData),
            'identifier' => $manifestData['identifier'] ?? uniqid('scorm_'),
            'version' => $this->detectScormVersion($manifestData),
            'status' => 'ready',
        ]);
    }

    /**
     * Parse the SCORM manifest file.
     */
    protected function parseManifest(string $manifestPath): array
    {
        $xml = simplexml_load_file($manifestPath);
        if (! $xml) {
            throw new \Exception('Invalid manifest XML file');
        }

        $manifest = [
            'identifier' => (string) $xml['identifier'],
            'version' => (string) $xml['version'],
            'title' => '',
            'organizations' => [],
            'resources' => [],
        ];

        // Parse organizations
        if (isset($xml->organizations)) {
            foreach ($xml->organizations->organization as $org) {
                $manifest['organizations'][] = [
                    'identifier' => (string) $org['identifier'],
                    'title' => (string) $org->title,
                    'items' => $this->parseItems($org->item),
                ];
            }
        }

        // Parse resources
        if (isset($xml->resources)) {
            foreach ($xml->resources->resource as $resource) {
                $manifest['resources'][] = [
                    'identifier' => (string) $resource['identifier'],
                    'type' => (string) $resource['type'],
                    'href' => (string) $resource['href'],
                    'scormtype' => (string) $resource['scormtype'],
                ];
            }
        }

        return $manifest;
    }

    /**
     * Parse organization items recursively.
     */
    protected function parseItems($items): array
    {
        $result = [];

        foreach ($items as $item) {
            $itemData = [
                'identifier' => (string) $item['identifier'],
                'identifierref' => (string) $item['identifierref'],
                'title' => (string) $item->title,
                'children' => [],
            ];

            if (isset($item->item)) {
                $itemData['children'] = $this->parseItems($item->item);
            }

            $result[] = $itemData;
        }

        return $result;
    }

    /**
     * Extract SCO (Shareable Content Object) data from manifest.
     */
    protected function extractScoData(array $manifestData): array
    {
        $scos = [];

        foreach ($manifestData['organizations'] as $org) {
            $scos = array_merge($scos, $this->extractScosFromItems($org['items'], $manifestData['resources']));
        }

        return $scos;
    }

    /**
     * Extract SCOs from organization items.
     */
    protected function extractScosFromItems(array $items, array $resources): array
    {
        $scos = [];

        foreach ($items as $item) {
            if (! empty($item['identifierref'])) {
                $resource = $this->findResource($item['identifierref'], $resources);
                if ($resource && $resource['type'] === 'webcontent') {
                    $scos[] = [
                        'identifier' => $item['identifier'],
                        'title' => $item['title'],
                        'launch_url' => $resource['href'],
                        'resource_identifier' => $resource['identifier'],
                    ];
                }
            }

            if (! empty($item['children'])) {
                $scos = array_merge($scos, $this->extractScosFromItems($item['children'], $resources));
            }
        }

        return $scos;
    }

    /**
     * Find a resource by identifier.
     */
    protected function findResource(string $identifier, array $resources): ?array
    {
        foreach ($resources as $resource) {
            if ($resource['identifier'] === $identifier) {
                return $resource;
            }
        }

        return null;
    }

    /**
     * Find the entry point for the SCORM package.
     */
    protected function findEntryPoint(array $manifestData): ?string
    {
        $scoData = $this->extractScoData($manifestData);

        return $scoData[0]['launch_url'] ?? null;
    }

    /**
     * Detect SCORM version from manifest.
     */
    protected function detectScormVersion(array $manifestData): string
    {
        // Simple version detection based on manifest structure
        if (isset($manifestData['version'])) {
            return $manifestData['version'];
        }

        // Default to SCORM 1.2
        return '1.2';
    }

    /**
     * Get the launch URL for a SCORM package.
     */
    public function getLaunchUrl(ScormPackage $scormPackage, int $userId): string
    {
        if (! $scormPackage->isReady() || ! $scormPackage->entry_point) {
            throw new \Exception('SCORM package is not ready or has no entry point');
        }

        // For testing purposes, create a simple player URL that shows the directory listing
        return route('courses.scorm.player', [
            'course' => $scormPackage->course_id,
            'scormPackage' => $scormPackage->id,
            'user_id' => $userId
        ]);
    }
}
