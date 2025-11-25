<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/auth_helper.php';

if (!isset($_GET['slug'])) {
    header('Location: index.php');
    exit();
}

 $slug = $_GET['slug'];
 $tool = getToolBySlug($pdo, $slug);

if (!$tool) {
    header('Location: index.php');
    exit();
}

 $reviews = getReviewsForTool($pdo, $tool['id']);
 $averageRating = getAverageRating($pdo, $tool['id']);

include 'templates/header.php';
include 'templates/tool-single.php';
include 'templates/footer.php';
?>