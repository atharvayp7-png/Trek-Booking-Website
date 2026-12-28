<?php
/**
 * Resolves the best matching image path for a trek package without
 * requiring database schema changes or overwriting existing assets.
 */
function get_trek_image($row) {
    if (!empty($row['image'])) {
        $uploaded = "uploads/" . $row['image'];
        if (file_exists(__DIR__ . '/../' . $uploaded)) {
            return $uploaded;
        }
    }

    $name = strtolower(trim($row['Trek Name'] ?? ''));
    $location = strtolower(trim($row['Location'] ?? ''));
    $haystack = $name . ' ' . $location;

    if (strpos($haystack, 'goa') !== false) {
        return 'assets/images/goaimg.avif';
    }
    if (strpos($haystack, 'kerala') !== false) {
        return 'assets/images/keralapic.avif';
    }
    if (strpos($haystack, 'spiti') !== false) {
        return 'assets/images/spiti.avif';
    }
    if (strpos($haystack, 'annapurna') !== false) {
        return 'assets/images/photo-1551632811-561732d1e306.jpeg';
    }
    if (strpos($haystack, 'base camp') !== false || strpos($haystack, 'camp') !== false) {
        return 'assets/images/Everest-Base-Camp-Trek-difficulty.png';
    }
    if (strpos($haystack, 'everest') !== false || strpos($haystack, 'himalaya') !== false || strpos($haystack, 'nepal') !== false) {
        return 'assets/images/nepal_himalaya-gavin-bate-on-peak-1.jpg';
    }
    if (strpos($haystack, 'kilimanjaro') !== false) {
        return 'assets/images/Team-summit-photo-on-Kilimanjaro.jpg';
    }
    if (strpos($haystack, 'inca') !== false || strpos($haystack, 'machu') !== false || strpos($haystack, 'peru') !== false) {
        return 'assets/images/inca-trail-tours-20242025-book-your-next-trek-to-machu-picchu-010-01.jpg';
    }
    if (strpos($haystack, 'torres') !== false || strpos($haystack, 'patagonia') !== false || strpos($haystack, 'chile') !== false) {
        return 'assets/images/Your-Guide-to-Exploring-Torres-del-Paine-National-Park-in-Patagonia-Chile-Mirador-Las-Torres-hike-couple.jpg';
    }
    if (strpos($haystack, 'valley') !== false) {
        return 'assets/images/vv.jpeg';
    }

    return 'assets/images/trekimg.jpeg';
}
?>
