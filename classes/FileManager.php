<?php
class FileManager {
    public function readJson($file) {
        if (!file_exists($file)) {
            return [];
        }
        $content = file_get_contents($file);
        return json_decode($content, true) ?: [];
    }
    
    public function writeJson($file, $data) {
        return file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT)) !== false;
    }
}
?>