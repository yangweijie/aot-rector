<?php

declare(strict_types=1);

namespace Aot\Rector;

/**
 * Patcher configuration constants.
 * Paths are resolved relative to the project root at runtime.
 */
final class PatcherConfig
{
    /** Directory containing generated patches */
    public const PATCHES_DIR = 'patches';

    /** Directory where Rector outputs transformed files (mirrors vendor/ structure) */
    public const AOT_OUTPUT_DIR = '@aot';

    /** Vendor directory */
    public const VENDOR_DIR = 'vendor';

    /** Rector binary path (relative to project root) */
    public const RECTOR_BIN = 'vendor/bin/rector';

    /** Rector config path (relative to project root) */
    public const RECTOR_CONFIG = 'rector.php';

    /** Patch manifest file (relative to project root) */
    public const PATCH_MANIFEST = 'patches/.manifest.json';

    /**
     * Resolve a relative path to an absolute path using project root.
     */
    public static function resolve(string $relativePath): string
    {
        return getcwd() . '/' . ltrim($relativePath, '/');
    }
}
