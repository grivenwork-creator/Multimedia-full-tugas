
<?php
$questions = [
    [
        "category" => "General Knowledge",
        "question" => "What is the capital city of Indonesia?",
        "options" => ["Jakarta", "Bandung", "Surabaya", "Yogyakarta"],
        "answer" => "Jakarta"
    ],
    [
        "category" => "Artificial Intelligence",
        "question" => "What does AI stand for?",
        "options" => [
            "Automatic Internet",
            "Artificial Intelligence",
            "Advanced Information",
            "Applied Interface"
        ],
        "answer" => "Artificial Intelligence"
    ],
    [
        "category" => "Technology",
        "question" => "Which company developed the iPhone?",
        "options" => ["Samsung", "Microsoft", "Apple", "Google"],
        "answer" => "Apple"
    ],
    [
        "category" => "Programming",
        "question" => "Which language is used to style web pages?",
        "options" => ["HTML", "CSS", "PHP", "Python"],
        "answer" => "CSS"
    ],
    [
        "category" => "Programming",
        "question" => "What does PHP stand for?",
        "options" => [
            "Personal Home Page",
            "Private Hosting Program",
            "Program High Performance",
            "Public HTML Processor"
        ],
        "answer" => "Personal Home Page"
    ]
];

if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION["quiz_index"])) {
    $_SESSION["quiz_index"] = 0;
    $_SESSION["score"] = 0;
}

if (isset($_POST["restart"])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

if (isset($_POST["answer"])) {
    $index = $_SESSION["quiz_index"];

    if ($_POST["answer"] === $questions[$index]["answer"]) {
        $_SESSION["score"]++;
    }

    $_SESSION["quiz_index"]++;
    header("Location: index.php");
    exit;
}

$index = $_SESSION["quiz_index"];
$total = count($questions);
$finished = $index >= $total;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Website</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            width: 100%;
            max-width: 600px;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
        }

        .info {
            display: flex;
            justify-content: space-between;
            color: #666;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .progress {
            height: 9px;
            background: #eee;
            border-radius: 10px;
            margin-bottom: 25px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: #667eea;
        }

        .question {
            font-size: 21px;
            font-weight: bold;
            color: #333;
            margin-bottom: 25px;
        }

        .option {
            display: block;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 10px;
            margin-bottom: 12px;
            cursor: pointer;
            transition: 0.2s;
        }

        .option:hover {
            border-color: #667eea;
            background: #f4f3ff;
        }

        .option input {
            margin-right: 10px;
        }

        button {
            width: 100%;
            padding: 15px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 15px;
        }

        button:hover {
            background: #5265cf;
        }

        .result {
            text-align: center;
        }

        .score {
            font-size: 45px;
            color: #667eea;
            font-weight: bold;
            margin: 25px 0;
        }
    </style>
</head>

<body>

<div class="container">

    <?php if (!$finished): ?>

        <h1>Quiz Time!</h1>
        <p class="subtitle">Test your knowledge</p>

        <div class="info">
            <span>Question <?= $index + 1 ?> / <?= $total ?></span>
            <span>Score: <?= $_SESSION["score"] ?></span>
        </div>

        <div class="progress">
            <div class="progress-bar"
                 style="width: <?= (($index + 1) / $total) * 100 ?>%">
            </div>
        </div>

        <p class="subtitle">
            <?= htmlspecialchars($questions[$index]["category"]) ?>
        </p>

        <div class="question">
            <?= htmlspecialchars($questions[$index]["question"]) ?>
        </div>

        <form method="POST">
            <?php foreach ($questions[$index]["options"] as $option): ?>
                <label class="option">
                    <input
                        type="radio"
                        name="answer"
                        value="<?= htmlspecialchars($option, ENT_QUOTES) ?>"
                        required
                    >
                    <?= htmlspecialchars($option) ?>
                </label>
            <?php endforeach; ?>

            <button type="submit">Submit Answer</button>
        </form>

    <?php else: ?>

        <div class="result">
            <h1>Quiz Completed!</h1>
            <p class="subtitle">Your final score is</p>

            <div class="score">
                <?= $_SESSION["score"] ?> / <?= $total ?>
            </div>

            <p>
                <?php
                $percentage = ($_SESSION["score"] / $total) * 100;

                if ($percentage == 100) {
                    echo "Excellent! Perfect score!";
                } elseif ($percentage >= 60) {
                    echo "Good job! Keep learning!";
                } else {
                    echo "Keep practicing. You can do it!";
                }
                ?>
            </p>

            <form method="POST">
                <button type="submit" name="restart">
                    Try Again
                </button>
            </form>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
