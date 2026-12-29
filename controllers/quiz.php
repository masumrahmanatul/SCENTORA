<?php
require __DIR__ . "/catalogue.php";
$questions = [
    "family" => ["Which family draws you in?", $families],
    "occasion" => ["When will you wear it?", $occasions],
    "projection" => ["How strong should it be?", $strengths],
    "season" => ["Which season are you shopping for?", $seasons]
];
$tips = [
    "Summer" => "In the heat, start with light citrus or aquatic notes.",
    "Monsoon" => "Try gentle florals and light woods for humid days.",
    "Winter" => "Cool evenings suit warm amber, vanilla and oud."
];
$quiz = [];
$list = [];
$submitted = $isPost || isset($_GET["budget"]);
if ($submitted) {
    foreach ($questions as $key => $question) {
        $quiz[$key] = field($key);
        if (!in_array($quiz[$key], $question[1], true)) {
            $error = "Choose one answer for each question.";
        }
    }
    $quiz["budget"] = field("budget");
    if (!ctype_digit($quiz["budget"]) || $quiz["budget"] < 1000) {
        $error = "Enter a whole number of at least BDT 1,000.";
    }
    if (!$error) {
        $list = array_slice($perfumes->recommendations([], $quiz), 0, 5);
    }
}
$title = "Fragrance quiz";
$view = "quiz";
if ($isAjax) {
    if ($error) {
        problem($error);
    }
    require __DIR__ . "/../views/quizResults.php";
    exit();
}
require __DIR__ . "/../views/quiz.php";
