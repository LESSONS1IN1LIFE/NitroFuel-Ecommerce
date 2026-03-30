<?php
$files = glob('app/Models/*.php');
foreach ($files as $file) {
    if (basename($file) !== 'User.php') {
        $content = file_get_contents($file);
        if (strpos($content, 'class ') !== false && strpos($content, 'extends Model') !== false) {
            $content = preg_replace('/\{\s*use HasFactory;/s', "{\n    use HasFactory;\n\n    protected \$guarded = [];", $content);
            file_put_contents($file, $content);
        }
    }
}
echo "Models updated.";
