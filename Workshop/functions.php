<?php

function formatDuration($weeks) {
    return $weeks == 1 ? "1 week" : $weeks . " weeks";
}

function getCourseSummaries($courses) {

    $summaries = [];

    foreach ($courses as $course) {
        $summaries[] = $course["title"] . " (" .
                       formatDuration($course["length"]) . ")";
    }

    return $summaries;
}

?>