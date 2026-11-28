<?php
/**
 * multiSiteHelper.php
 * 
 * Provides site detection, asset path/URL resolution, and database routing
 * for running multiple Treatise sites in a single consolidated Docker container.
 * 
 * Single-site mode -> multi-site/ folder does NOT exist -> returns paths/db unchanged.
 * Multi-site mode  -> multi-site/ folder EXISTS -> routes assets to multi-site/<siteName>/
 *                     and database to treatise_<siteName>.
 */

function getSiteName(): string {
    static $cachedSite = null;
    if ($cachedSite !== null) {
        return $cachedSite;
    }

    if (!empty($_GET['site'])) {
        $cachedSite = preg_replace('/[^a-zA-Z0-9_\-]/', '', strtolower($_GET['site']));
        return $cachedSite;
    }
    if (!empty($_POST['site'])) {
        $cachedSite = preg_replace('/[^a-zA-Z0-9_\-]/', '', strtolower($_POST['site']));
        return $cachedSite;
    }
    if (!empty($_SERVER['HTTP_X_SITE_NAME'])) {
        $cachedSite = preg_replace('/[^a-zA-Z0-9_\-]/', '', strtolower($_SERVER['HTTP_X_SITE_NAME']));
        return $cachedSite;
    }

    $host = $_SERVER['HTTP_X_FORWARDED_HOST'] ?? $_SERVER['HTTP_HOST'] ?? $_SERVER['SERVER_NAME'] ?? getenv('SITE_NAME') ?? '';
    $host = strtolower(explode(':', $host)[0]);

    if (!empty($host)) {
        if ($host === 'treatise.geolex.org') {
            $cachedSite = 'treatise';
            return $cachedSite;
        }

        // Subsite pattern: <subsite>.treatise.geolex.org or <subsite>.geolex.org
        $parts = explode('.', $host);
        $candidate = $parts[0];

        // Handle known aliases: coral -> cnidaria
        if ($candidate === 'coral') {
            $candidate = 'cnidaria';
        }

        $cachedSite = preg_replace('/[^a-zA-Z0-9_\-]/', '', $candidate);
        return $cachedSite;
    }

    // Default fallback
    $cachedSite = 'treatise';
    return $cachedSite;
}

function isMultiSiteMode(): bool {
    static $result = null;
    if ($result === null) {
        $result = is_dir(__DIR__ . '/multi-site');
    }
    return $result;
}

/**
 * Resolves the database name for the current site.
 * Single-site mode: 'myDB'
 * Multi-site mode:  'treatise_<siteName>'
 */
function getSiteDbName(): string {
    if (!isMultiSiteMode()) {
        return 'myDB';
    }
    $site = getSiteName();
    return 'treatise_' . $site;
}

/**
 * Resolves URLs for HTML output (<img src>, <a href>, etc.)
 */
function getSiteAssetUrl(string $relativePath): string {
    if (!isMultiSiteMode()) {
        return $relativePath;
    }
    $hasLeadingSlash = (strpos($relativePath, '/') === 0);
    $cleanPath = ltrim($relativePath, './');
    $site = getSiteName();
    $siteDir = __DIR__ . '/multi-site/' . $site;
    $full = $siteDir . '/' . $cleanPath;

    if (file_exists($full) || is_dir($full)) {
        return '/multi-site/' . $site . '/' . $cleanPath;
    }
    return $relativePath;
}

/**
 * Resolves filesystem paths for PHP operations (fopen, file_exists, scandir, unlink, etc.)
 */
function getSiteAssetPath(string $relativePath, bool $forWriting = false): string {
    $cleanPath = ltrim($relativePath, './');
    // Normalize /app/ prefix if present
    if (strpos($cleanPath, 'app/') === 0) {
        $cleanPath = substr($cleanPath, 4);
    }

    if (!isMultiSiteMode()) {
        return __DIR__ . '/' . $cleanPath;
    }

    $site = getSiteName();
    $siteDir = __DIR__ . '/multi-site/' . $site;
    $siteSpecific = $siteDir . '/' . $cleanPath;

    if ($forWriting) {
        if (!is_dir($siteDir)) {
            @mkdir($siteDir, 0775, true);
        }
        $targetDir = is_dir($siteSpecific) ? $siteSpecific : dirname($siteSpecific);
        if (!is_dir($targetDir)) {
            @mkdir($targetDir, 0775, true);
        }
        return $siteSpecific;
    }

    if (file_exists($siteSpecific) || is_dir($siteSpecific)) {
        return $siteSpecific;
    }

    return __DIR__ . '/' . $cleanPath;
}

/**
 * Returns path to a per-site PHP override file if it exists, or null.
 * Example: getSiteOverrideFile('OVERRIDE_index.php')
 */
function getSiteOverrideFile(string $filename): ?string {
    if (!isMultiSiteMode()) {
        return null;
    }
    $cleanName = ltrim($filename, '/');
    $path = __DIR__ . '/multi-site/' . getSiteName() . '/' . $cleanName;
    return file_exists($path) ? $path : null;
}
