<?php
    function getMongoManager() {
        return new MongoDB\Driver\Manager("mongodb://localhost:27017");
    }
?>
