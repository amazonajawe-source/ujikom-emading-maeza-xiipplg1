<?php
echo "<h2>Mencari dan Mengubah Semua Warna Ungu ke Biru Muda</h2>";

// Define all possible file extensions and directories to check
$directories = [
    '.',
    'css',
    'js', 
    'pages',
    'includes'
];

$extensions = ['php', 'css', 'html', 'js'];

// Color mappings - more comprehensive
$colorMappings = [
    // Hex colors
    '#5DADE2' => '#5DADE2',
    '#3498DB' => '#3498DB', 
    '#3498DB' => '#3498DB',
    '#5DADE2' => '#5DADE2',
    '#85C1E9' => '#85C1E9',
    '#3498DB' => '#3498DB',
    
    // RGB colors
    'rgb(93, 173, 226)' => 'rgb(93, 173, 226)',
    'rgb(52, 152, 219)' => 'rgb(52, 152, 219)',
    'rgb(52, 152, 219)' => 'rgb(52, 152, 219)',
    
    // RGBA colors
    'rgba(93, 173, 226' => 'rgba(93, 173, 226',
    'rgba(52, 152, 219' => 'rgba(52, 152, 219',
    'rgba(52, 152, 219' => 'rgba(52, 152, 219',
    
    // HSL colors (common purple variations)
    'hsl(206, 73%, 65%)' => 'hsl(206, 73%, 65%)',
    'hsl(204, 70%, 53%)' => 'hsl(204, 70%, 53%)',
];

$filesProcessed = 0;
$filesChanged = 0;

function scanDirectory($dir, $extensions, $colorMappings, &$filesProcessed, &$filesChanged) {
    $files = scandir($dir);
    
    foreach ($files as $file) {
        if ($file == '.' || $file == '..') continue;
        
        $fullPath = $dir . '/' . $file;
        
        if (is_dir($fullPath)) {
            // Skip certain directories
            if (in_array($file, ['uploads', 'images', '.git', 'node_modules'])) continue;
            scanDirectory($fullPath, $extensions, $colorMappings, $filesProcessed, $filesChanged);
        } else {
            $ext = pathinfo($file, PATHINFO_EXTENSION);
            if (in_array($ext, $extensions)) {
                processFile($fullPath, $colorMappings, $filesProcessed, $filesChanged);
            }
        }
    }
}

function processFile($filePath, $colorMappings, &$filesProcessed, &$filesChanged) {
    $filesProcessed++;
    
    if (!is_readable($filePath) || !is_writable($filePath)) {
        echo "<p>⚠️ Cannot access: $filePath</p>";
        return;
    }
    
    $content = file_get_contents($filePath);
    $originalContent = $content;
    
    $changesInFile = 0;
    foreach ($colorMappings as $oldColor => $newColor) {
        $newContent = str_replace($oldColor, $newColor, $content);
        if ($newContent !== $content) {
            $changesInFile += substr_count($content, $oldColor);
            $content = $newContent;
        }
    }
    
    if ($content !== $originalContent) {
        file_put_contents($filePath, $content);
        echo "<p>✅ Updated $changesInFile color(s) in: $filePath</p>";
        $filesChanged++;
    }
}

// Process all directories
foreach ($directories as $dir) {
    if (is_dir($dir)) {
        echo "<h3>Scanning directory: $dir</h3>";
        scanDirectory($dir, $extensions, $colorMappings, $filesProcessed, $filesChanged);
    }
}

echo "<hr>";
echo "<h3>📊 Summary</h3>";
echo "<p>Files processed: $filesProcessed</p>";
echo "<p>Files changed: $filesChanged</p>";

if ($filesChanged > 0) {
    echo "<p>✅ <strong>All purple colors have been changed to light blue!</strong></p>";
} else {
    echo "<p>ℹ️ No purple colors found to change.</p>";
}

echo "<h3>🎨 Color Mappings Applied:</h3>";
echo "<ul>";
foreach ($colorMappings as $old => $new) {
    echo "<li><code>$old</code> → <code>$new</code></li>";
}
echo "</ul>";

echo "<p><a href='index.php'>🔗 View Homepage</a></p>";
echo "<p><a href='pages/admin.php'>🔗 View Admin Dashboard</a></p>";
echo "<p><a href='login.php'>🔗 View Login Page</a></p>";
?>