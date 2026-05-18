<?php

declare(strict_types=1);

namespace Aot\Rector;

use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * AOT Patcher - Applies AOT-compatible patches to vendor/ code.
 *
 * Called by the aot:rector composer script after Rector transforms vendor code.
 */
final class Patcher
{
    /**
     * Run the full patching workflow.
     *
     * Steps:
     * 1. Ensure output directories exist
     * 2. Generate patch files in patches/ (diff between vendor/ and @aot/)
     * 3. Apply patches to vendor/
     */
    public static function run(): void
    {
        $patcher = new self();
        $patcher->ensureDirectories();
        $patcher->generatePatches();
        $patcher->applyPatches();
    }

    private function ensureDirectories(): void
    {
        $dirs = [
            PatcherConfig::resolve(PatcherConfig::PATCHES_DIR),
            PatcherConfig::resolve(PatcherConfig::AOT_OUTPUT_DIR),
        ];

        foreach ($dirs as $dir) {
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
                echo "  Created directory: {$dir}\n";
            }
        }
    }

    private function generatePatches(): void
    {
        echo "\n=== Step 2: Generating patches ===\n";

        $aotDir = PatcherConfig::resolve(PatcherConfig::AOT_OUTPUT_DIR);
        $vendorDir = PatcherConfig::resolve(PatcherConfig::VENDOR_DIR);
        $patchesDir = PatcherConfig::resolve(PatcherConfig::PATCHES_DIR);

        if (!is_dir($aotDir)) {
            echo "  ⚠ AOT output directory not found. Skipping patch generation.\n";
            return;
        }

        $patchedFiles = [];
        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($aotDir, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::SELF_FIRST
        );

        $patchCount = 0;

        foreach ($iterator as $aotFile) {
            if (!$aotFile->isFile() || $aotFile->getExtension() !== 'php') {
                continue;
            }

            $relativePath = substr(
                $aotFile->getPathname(),
                strlen(rtrim($aotDir, '/')) + 1
            );

            // Rector's withOutputPath() mirrors the full input path.
            // If sources are under vendor/, output will be @aot/vendor/...
            // Strip the leading vendor/ prefix so we can match against vendor/.
            if (str_starts_with($relativePath, 'vendor/')) {
                $relativePath = substr($relativePath, strlen('vendor/'));
            }

            $vendorFile = $vendorDir . '/' . $relativePath;

            if (!file_exists($vendorFile)) {
                continue;
            }

            $vendorContent = file_get_contents($vendorFile);
            $aotContent = file_get_contents($aotFile->getPathname());

            if ($vendorContent === $aotContent) {
                continue;
            }

            $patchFile = $patchesDir . '/' . $relativePath . '.patch';
            $patchFileDir = dirname($patchFile);

            if (!is_dir($patchFileDir)) {
                mkdir($patchFileDir, 0755, true);
            }

            file_put_contents($patchFile, $aotContent); // Store transformed content as patch
            $patchedFiles[] = $relativePath;
            $patchCount++;

            echo "  📝 Generated patch: {$relativePath}.patch\n";
        }

        file_put_contents(
            PatcherConfig::resolve(PatcherConfig::PATCH_MANIFEST),
            json_encode($patchedFiles, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );

        echo "  ✅ Generated {$patchCount} patch(es).\n";
        if ($patchCount === 0) {
            echo "  No changes needed (vendor code is already AOT-compatible).\n";
        }
    }

    private function applyPatches(): void
    {
        echo "\n=== Step 3: Applying patches to vendor/ ===\n";

        $patchesDir = PatcherConfig::resolve(PatcherConfig::PATCHES_DIR);
        $vendorDir = PatcherConfig::resolve(PatcherConfig::VENDOR_DIR);
        $aotDir = PatcherConfig::resolve(PatcherConfig::AOT_OUTPUT_DIR);

        if (!is_dir($patchesDir)) {
            echo "  No patches directory found.\n";
            return;
        }

        $manifest = [];
        $manifestPath = PatcherConfig::resolve(PatcherConfig::PATCH_MANIFEST);
        if (file_exists($manifestPath)) {
            $manifest = json_decode(file_get_contents($manifestPath), true) ?? [];
        }

        $applyCount = 0;

        foreach ($manifest as $relativePath) {
            $aotFile = $aotDir . '/' . $relativePath;
            $vendorFile = $vendorDir . '/' . $relativePath;

            if (!file_exists($aotFile)) {
                continue;
            }

            $vendorContent = file_exists($vendorFile) ? file_get_contents($vendorFile) : '';
            $aotContent = file_get_contents($aotFile);

            if ($vendorContent === $aotContent) {
                continue;
            }

            $vendorFileDir = dirname($vendorFile);
            if (!is_dir($vendorFileDir)) {
                mkdir($vendorFileDir, 0755, true);
            }

            file_put_contents($vendorFile, $aotContent);
            $applyCount++;

            echo "  ✅ Applied: {$relativePath}\n";
        }

        echo "  ✅ Applied {$applyCount} patch(es) to vendor/.\n";
    }
}
