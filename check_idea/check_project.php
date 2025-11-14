<?php
// -----------------------------------------------------------
// IdeaCheck – Project Finder Backend
// Fetches project-specific results from GitHub & YouTube
// -----------------------------------------------------------

// Enable all errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Allow frontend requests (CORS)
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// Include config (API key)
include 'config.php'; // $YOUTUBE_API_KEY should be defined here

// Get query from frontend
$query = isset($_GET['query']) ? trim($_GET['query']) : '';

if (!$query) {
    echo json_encode(['error' => 'No project idea provided.']);
    exit;
}

// Initialize results and error variables
$githubResults = [];
$youtubeResults = [];
$githubError = '';
$youtubeError = '';

// -----------------------------------------------------------
// GitHub Search (Project-focused)
// -----------------------------------------------------------
try {
    // Append "project" to query & sort by stars
    $githubUrl = "https://api.github.com/search/repositories?q=" . urlencode($query . " project") . "&sort=stars&order=desc&per_page=20";

    $opts = [
        "http" => [
            "method" => "GET",
            "header" => "User-Agent: IdeaCheck-App"
        ]
    ];

    $context = stream_context_create($opts);
    $githubResponse = @file_get_contents($githubUrl, false, $context);

    if ($githubResponse === FALSE) {
        $githubError = "Unable to fetch GitHub project results.";
    } else {
        $githubData = json_decode($githubResponse, true);
        if (isset($githubData['items'])) {
            // Optional: filter out repos with 0 stars
            $githubResults = array_filter($githubData['items'], function($repo) {
                return $repo['stargazers_count'] > 0;
            });
        }
    }
} catch (Exception $e) {
    $githubError = $e->getMessage();
}

// -----------------------------------------------------------
// YouTube Search (Project-focused)
// -----------------------------------------------------------
try {
    // Append "project" to the query for more relevant project videos
    $youtubeUrl = "https://www.googleapis.com/youtube/v3/search?part=snippet&type=video&maxResults=5&q=" . urlencode($query . " project") . "&key={$YOUTUBE_API_KEY}";

    $youtubeResponse = @file_get_contents($youtubeUrl);

    if ($youtubeResponse === FALSE) {
        $youtubeError = "Unable to fetch YouTube project results.";
    } else {
        $youtubeData = json_decode($youtubeResponse, true);
        if (isset($youtubeData['items'])) {
            $youtubeResults = $youtubeData['items'];
        }
    }
} catch (Exception $e) {
    $youtubeError = $e->getMessage();
}

// -----------------------------------------------------------
// Build JSON Response
// -----------------------------------------------------------
$response = [
    'github' => $githubResults,
    'youtube' => $youtubeResults,
];

if (!empty($githubError)) {
    $response['github_error'] = $githubError;
}

if (!empty($youtubeError)) {
    $response['youtube_error'] = $youtubeError;
}

if (empty($githubResults) && empty($youtubeResults)) {
    $response['message'] = "No projects found for '{$query}' on GitHub or YouTube.";
}

// Return JSON
echo json_encode($response, JSON_PRETTY_PRINT);
?>
