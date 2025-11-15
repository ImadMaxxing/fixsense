<?php


$scenarioMapping = [
    'transmission_slipping' => '7.0',
    'harsh_shifting' => '7.1',
    'delayed_engagement' => '7.2',
    'transmission_overheating' => '7.3',
    'torque_converter_issues' => '7.4',
    'electronic_control_failures' => '7.5'
];

try {
  

    foreach ($scenarios as $key => $scenario) {
        $scenarioId = $scenarioMapping[$key];

        // ✅ Insert scenario (pastikan semua column ikut table sebenar)
        $stmt = $pdo->prepare("
            INSERT INTO scenarios 
            (id, title, description, category, image_path, created_by, root_cause, solution, learning)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $scenarioId,
            $scenario['title'],
            $scenario['steps'][0]['problem'],
            'Transmission System Problems', //
            $scenario['image'],
            6, // lecturer ID
            $scenario['root_cause'] ?? 'N/A',
            $scenario['solution'] ?? 'N/A',
            $scenario['learning'] ?? 'N/A'
        ]);

        // ✅ Insert steps & options
        $stepNum = 1;
        foreach ($scenario['steps'] as $step) {
            $stmtStep = $pdo->prepare("
                INSERT INTO steps (scenario_id, step_number, description)
                VALUES (?, ?, ?)
            ");
            $stmtStep->execute([$scenarioId, $stepNum, $step['problem']]);
            $stepId = $pdo->lastInsertId();

            foreach ($step['options'] as $opt) {
                $stmtOpt = $pdo->prepare("
                    INSERT INTO options (step_id, text, is_correct, explanation)
                    VALUES (?, ?, ?, ?)
                ");
                $stmtOpt->execute([
                    $stepId,
                    $opt['text'],
                    $opt['isCorrect'] ? 1 : 0,
                    $opt['isCorrect'] ? $step['feedbackCorrect'] : $step['feedbackIncorrect']
                ]);
            }

            $stepNum++;
        }
    }

    echo "<h3 style='color:green;'>✅ Migration complete successfully!</h3>";
} catch (PDOException $e) {
    echo "<h3 style='color:red;'>❌ Migration failed: " . $e->getMessage() . "</h3>";
}
