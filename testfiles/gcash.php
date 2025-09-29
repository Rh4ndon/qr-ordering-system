<?php

function hideNameLikeGCash($fullName)
{
    $words = explode(' ', trim($fullName));
    $hiddenWords = [];

    foreach ($words as $word) {
        // Skip empty words
        if (empty($word)) {
            continue;
        }

        $length = strlen($word);

        if ($length <= 1) {
            // Single character words remain as is
            $hiddenWords[] = $word;
        } elseif ($length == 2) {
            // Two character words: show first, hide second
            $hiddenWords[] = $word[0] . '*';
        } else {
            // Three or more characters: show first and last, hide middle
            $hiddenWords[] = $word[0] . str_repeat('*', $length - 2) . $word[$length - 1];
        }
    }

    return implode(' ', $hiddenWords);
}

// GCash-style name hiding with separate firstName and lastName parameters
function hideNameGCashStyle($firstName, $lastName)
{
    $hiddenParts = [];

    // Process firstName (can contain multiple names)
    if (!empty($firstName)) {
        $firstNames = explode(' ', trim($firstName));

        foreach ($firstNames as $name) {
            if (empty($name)) {
                continue;
            }

            $length = strlen($name);

            if ($length <= 2) {
                // Short names: show first character only
                $hiddenParts[] = $name[0] . str_repeat('*', $length - 1);
            } else {
                // Longer names: show first, hide middle, show last
                $hiddenParts[] = $name[0] . str_repeat('*', $length - 2) . $name[$length - 1];
            }
        }
    }

    // Process lastName - always show first character with period
    if (!empty($lastName)) {
        $hiddenParts[] = $lastName[0] . '.';
    }

    return implode(' ', $hiddenParts);
}

// Test examples with separate firstName and lastName
$testCases = [
    ['Juan', 'Dela Cruz'],
    ['Maria', 'Santos'],
    ['Jose', 'Rizal'],
    ['Anna Mae', 'Blas'],
    ['John', 'Doe'],
    ['A B', 'C']
];

echo "Testing GCash-style name hiding with separate parameters:\n\n";

foreach ($testCases as $case) {
    $firstName = $case[0];
    $lastName = $case[1];
    $fullName = $firstName . ' ' . $lastName;

    echo "Original: $fullName\n";
    echo "<br>";
    echo "Hidden:   " . hideNameLikeGCash($fullName) . "\n";
    echo "<br>";
    echo "GCash:    " . hideNameGCashStyle($firstName, $lastName) . "\n";
    echo "<br>";
    echo "---\n";
    echo "<br>";
}
