<?php
$files = glob('app/Models/*.php');
foreach ($files as $file) {
    if (basename($file) !== 'User.php') {
        $content = file_get_contents($file);
        if (strpos($content, 'protected $guarded') === false) {
            if (strpos($content, 'class ') !== false && strpos($content, 'extends Model') !== false) {
                // Insert protected $guarded = []; right after the opening brace of the class
                $content = preg_replace('/class\s+[A-Za-z0-9_]+\s+extends\s+Model\s*\{/', "$0\n    protected \$guarded = [];\n", $content);
                file_put_contents($file, $content);
            }
        }
    }
}
echo "Models updated safely.";
