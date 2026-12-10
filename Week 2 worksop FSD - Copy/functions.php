
<?php

// Function 1 - Format Duration

function formatDuration($weeks) {

    return $weeks === 1 ? "1 week" : $weeks . " weeks";

}


// Function 2 - Get Courses By Level

function getCoursesByLevel($courses, $level) {

    return array_filter(
        $courses,
        fn($course) => $course["category"]["Level"] === $level
    );

}


// Function 3 - Get Course Summaries

function getCourseSummaries($courses) {

    return array_map(
        fn($course) => $course["title"] . " (" .
        formatDuration((int) $course["category"]["Length"]) . ")",
        $courses
    );

}


// Function 4 - Get Total Weeks

function getTotalWeeks($courses) {

    return array_reduce(
        $courses,
        fn($total, $course) => $total + (int) $course["category"]["Length"],
        0
    );

}

?>
