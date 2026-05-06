<?php
$dir = __DIR__ . '/database/migrations/';
$files = glob($dir . '*_create_*_table.php');

$schemas = [
    'subjects' => '$table->id();
            $table->string(\'name\');
            $table->text(\'description\')->nullable();
            $table->string(\'image\')->nullable();
            $table->timestamps();',
    
    'chapters' => '$table->id();
            $table->foreignId(\'subject_id\')->constrained()->onDelete(\'cascade\');
            $table->string(\'title\');
            $table->text(\'description\')->nullable();
            $table->integer(\'order\')->default(0);
            $table->timestamps();',
    
    'subchapters' => '$table->id();
            $table->foreignId(\'chapter_id\')->constrained()->onDelete(\'cascade\');
            $table->string(\'title\');
            $table->text(\'description\')->nullable();
            $table->integer(\'order\')->default(0);
            $table->timestamps();',
            
    'events' => '$table->id();
            $table->foreignId(\'subchapter_id\')->constrained()->onDelete(\'cascade\');
            $table->string(\'title\');
            $table->text(\'description\');
            $table->string(\'date_marker\')->nullable();
            $table->timestamps();',
            
    'materials' => '$table->id();
            $table->foreignId(\'event_id\')->constrained()->onDelete(\'cascade\');
            $table->string(\'title\');
            $table->text(\'description\')->nullable();
            $table->string(\'video_url\');
            $table->string(\'type\')->default(\'video\');
            $table->timestamps();',
            
    'missions' => '$table->id();
            $table->foreignId(\'material_id\')->constrained()->onDelete(\'cascade\');
            $table->string(\'title\');
            $table->text(\'description\');
            $table->integer(\'point_reward\')->default(50);
            $table->timestamps();',
            
    'mission_users' => '$table->id();
            $table->foreignId(\'mission_id\')->constrained()->onDelete(\'cascade\');
            $table->foreignId(\'user_id\')->constrained()->onDelete(\'cascade\');
            $table->enum(\'status\', [\'pending\', \'completed\'])->default(\'pending\');
            $table->timestamp(\'completed_at\')->nullable();
            $table->timestamps();',
            
    'points' => '$table->id();
            $table->foreignId(\'user_id\')->constrained()->onDelete(\'cascade\');
            $table->integer(\'amount\');
            $table->string(\'source\'); // e.g., "mission", "video", "login"
            $table->text(\'description\')->nullable();
            $table->timestamps();',
            
    'badges' => '$table->id();
            $table->string(\'name\');
            $table->text(\'description\')->nullable();
            $table->string(\'icon\')->nullable();
            $table->string(\'requirement_type\'); // e.g., "points", "missions"
            $table->integer(\'requirement_value\');
            $table->timestamps();',
            
    'user_badges' => '$table->id();
            $table->foreignId(\'user_id\')->constrained()->onDelete(\'cascade\');
            $table->foreignId(\'badge_id\')->constrained()->onDelete(\'cascade\');
            $table->timestamps();',
            
    'levels' => '$table->id();
            $table->string(\'name\');
            $table->integer(\'min_points\');
            $table->integer(\'max_points\')->nullable();
            $table->string(\'icon\')->nullable();
            $table->timestamps();',
            
    'reflections' => '$table->id();
            $table->foreignId(\'user_id\')->constrained()->onDelete(\'cascade\');
            $table->foreignId(\'material_id\')->constrained()->onDelete(\'cascade\');
            $table->text(\'content\');
            $table->text(\'feedback\')->nullable();
            $table->timestamps();',
            
    'comments' => '$table->id();
            $table->foreignId(\'user_id\')->constrained()->onDelete(\'cascade\');
            $table->foreignId(\'material_id\')->constrained()->onDelete(\'cascade\');
            $table->text(\'content\');
            $table->timestamps();',
            
    'activity_logs' => '$table->id();
            $table->foreignId(\'user_id\')->constrained()->onDelete(\'cascade\');
            $table->string(\'action\');
            $table->text(\'description\')->nullable();
            $table->timestamps();'
];

foreach ($files as $file) {
    $content = file_get_contents($file);
    preg_match('/create_([a-z_]+)_table/', basename($file), $matches);
    if (!isset($matches[1])) continue;
    
    $tableName = $matches[1];
    if (isset($schemas[$tableName])) {
        // Replace everything inside the Blueprint closure
        $content = preg_replace(
            '/Schema::create\(\'[a-z_]+\', function \(Blueprint \$table\) \{(.*?)\}\);/s',
            "Schema::create('$tableName', function (Blueprint \$table) {\n            " . $schemas[$tableName] . "\n        });",
            $content
        );
        file_put_contents($file, $content);
        echo "Updated $tableName\n";
    }
}
