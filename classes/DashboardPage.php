<?php
/** Home page: the dashboard markup lives in rooms.php (rooms, ballroom, dining, facilities, map, contact). */
class DashboardPage {
    public function render() {
        require __DIR__ . '/../rooms.php';
    }
}
