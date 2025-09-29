<?php
/**
 * Flavor.uz Backup Script
 * Ma'lumotlar bazasi va fayllarni backup qilish
 */

// Konfiguratsiya
$config = [
    'db_host' => '127.0.0.1',
    'db_name' => 'flavor',
    'db_user' => 'root',
    'db_pass' => '',
    'backup_dir' => __DIR__ . '/backups/',
    'max_backups' => 7, // 7 ta backup saqlash
];

// Backup papkasini yaratish
if (!is_dir($config['backup_dir'])) {
    mkdir($config['backup_dir'], 0755, true);
}

// Ma'lumotlar bazasi backup
function backupDatabase($config) {
    $filename = $config['backup_dir'] . 'database_' . date('Y-m-d_H-i-s') . '.sql';
    $command = sprintf(
        'mysqldump -h%s -u%s -p%s %s > %s',
        $config['db_host'],
        $config['db_user'],
        $config['db_pass'],
        $config['db_name'],
        $filename
    );
    
    exec($command, $output, $return);
    
    if ($return === 0) {
        echo "✅ Database backup: $filename\n";
        return $filename;
    } else {
        echo "❌ Database backup xatolik\n";
        return false;
    }
}

// Fayllar backup
function backupFiles($config) {
    $filename = $config['backup_dir'] . 'files_' . date('Y-m-d_H-i-s') . '.tar.gz';
    $command = sprintf(
        'tar -czf %s --exclude="backups" --exclude=".git" %s',
        $filename,
        __DIR__
    );
    
    exec($command, $output, $return);
    
    if ($return === 0) {
        echo "✅ Files backup: $filename\n";
        return $filename;
    } else {
        echo "❌ Files backup xatolik\n";
        return false;
    }
}

// Eski backup'larni o'chirish
function cleanOldBackups($config) {
    $files = glob($config['backup_dir'] . '*');
    if (count($files) > $config['max_backups']) {
        // Sana bo'yicha tartiblash
        usort($files, function($a, $b) {
            return filemtime($a) - filemtime($b);
        });
        
        // Eski fayllarni o'chirish
        $toDelete = array_slice($files, 0, count($files) - $config['max_backups']);
        foreach ($toDelete as $file) {
            unlink($file);
            echo "🗑️ Eski backup o'chirildi: " . basename($file) . "\n";
        }
    }
}

// Backup jarayonini boshlash
echo "🚀 Backup jarayoni boshlanmoqda...\n";
echo "📅 Sana: " . date('Y-m-d H:i:s') . "\n\n";

// Database backup
$dbBackup = backupDatabase($config);

// Fayllar backup
$filesBackup = backupFiles($config);

// Eski backup'larni tozalash
cleanOldBackups($config);

echo "\n✅ Backup jarayoni yakunlandi!\n";
echo "📁 Backup papkasi: " . $config['backup_dir'] . "\n";

// Backup fayllarini ko'rsatish
$backups = glob($config['backup_dir'] . '*');
echo "📊 Jami backup'lar: " . count($backups) . "\n";

foreach ($backups as $backup) {
    $size = filesize($backup);
    $sizeFormatted = $size > 1024*1024 ? 
        round($size / (1024*1024), 2) . ' MB' : 
        round($size / 1024, 2) . ' KB';
    echo "  - " . basename($backup) . " ($sizeFormatted)\n";
}
?>
