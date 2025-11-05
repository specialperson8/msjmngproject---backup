<?php
/**
 * Clean duplicate activities script
 * This will mark duplicate activities as inactive (soft delete)
 * Keeps only the FIRST occurrence of duplicate activities within 30 seconds window
 */

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "🧹 Starting duplicate activity cleanup...\n\n";

// Get all activities grouped by card_id, action, user_create, and field
$activities = DB::table('activities')
    ->where('isactive', '1')
    ->where('action', 'card_updated')
    ->orderBy('card_id')
    ->orderBy('created_at', 'asc')
    ->get();

echo "📊 Total active activities: " . $activities->count() . "\n\n";

$markedForDeletion = [];
$lastActivity = null;

foreach ($activities as $activity) {
    // Parse JSON data to get field
    $data = json_decode($activity->data, true);
    $field = $data['field'] ?? null;
    $oldValue = $data['old_value'] ?? null;
    $newValue = $data['new_value'] ?? null;
    
    // Skip if no change (old = new)
    if ($oldValue === $newValue) {
        echo "❌ Found activity with no change: ID {$activity->id} - {$activity->description}\n";
        echo "   Old: " . substr($oldValue, 0, 50) . "\n";
        echo "   New: " . substr($newValue, 0, 50) . "\n";
        $markedForDeletion[] = $activity->id;
        continue;
    }
    
    // Check for duplicate (same card, field, user within 30 seconds of last activity)
    if ($lastActivity 
        && $lastActivity->card_id === $activity->card_id
        && $lastActivity->user_create === $activity->user_create
        && $field) {
        
        $lastData = json_decode($lastActivity->data, true);
        $lastField = $lastData['field'] ?? null;
        
        if ($lastField === $field) {
            // Calculate time difference
            $lastTime = new DateTime($lastActivity->created_at);
            $currentTime = new DateTime($activity->created_at);
            $diff = $currentTime->getTimestamp() - $lastTime->getTimestamp();
            
            if ($diff <= 30) {
                echo "🔁 Found duplicate: ID {$activity->id} - {$activity->description}\n";
                echo "   Previous: ID {$lastActivity->id} at {$lastActivity->created_at}\n";
                echo "   Current:  ID {$activity->id} at {$activity->created_at}\n";
                echo "   Diff: {$diff} seconds\n\n";
                $markedForDeletion[] = $activity->id;
                continue;
            }
        }
    }
    
    // Update last activity for this card/user/field combination
    $lastActivity = $activity;
}

echo "\n📋 Summary:\n";
echo "   Total activities checked: " . $activities->count() . "\n";
echo "   Marked for deletion: " . count($markedForDeletion) . "\n\n";

if (count($markedForDeletion) > 0) {
    echo "🗑️  Activities to be marked as inactive:\n";
    foreach ($markedForDeletion as $id) {
        $activity = DB::table('activities')->where('id', $id)->first();
        echo "   - ID {$id}: {$activity->description} (created at {$activity->created_at})\n";
    }
    
    echo "\n⚠️  Ready to mark " . count($markedForDeletion) . " activities as inactive.\n";
    echo "Do you want to proceed? (yes/no): ";
    
    $handle = fopen("php://stdin", "r");
    $line = fgets($handle);
    $confirm = trim(strtolower($line));
    fclose($handle);
    
    if ($confirm === 'yes' || $confirm === 'y') {
        // Mark activities as inactive
        $updated = DB::table('activities')
            ->whereIn('id', $markedForDeletion)
            ->update([
                'isactive' => '0',
                'user_update' => 'system_cleanup'
            ]);
        
        echo "✅ Successfully marked {$updated} activities as inactive!\n";
    } else {
        echo "❌ Cleanup cancelled.\n";
    }
} else {
    echo "✅ No duplicate activities found!\n";
}

echo "\n🎉 Cleanup script completed!\n";
