<?php
class fus_pmo_port_closure_storage {

    protected $file;
    protected $data = array();

    public function __construct() {

        $this->file = $_SERVER['DOCUMENT_ROOT'].'/cron/storage.json';

        if (!is_writable($this->file))
            throw new Exception("File is not writeable.");
        // load data
        $json = file_get_contents($this->file);
        if (strlen($json) == 0)
            return;

        if (($this->data = json_decode($json, $assoc = TRUE)) === NULL)
            throw new Exception("Unable to decode $this->file.");
    }

    public function __destruct() {
        // overwrite existing data
        if (file_put_contents($this->file, json_encode($this->data)))
            return TRUE;
        else
            throw new Exception("Unable to write back to $this->file. Data will be lost.");
    }

    public function put($key, $data = 1) {
        if (!empty($data)) {
            if(array_key_exists($key, $this->data)){
                $this->data[$key] = $data;
            }else
                $this->data[$key] = $data;
            return true;
        }else
            throw new Exception('Unable to put the jSon Values');
    }

    public function get($key) {
        if(array_key_exists($key, $this->data))
                return $this->data[$key];
        else
            return 'f';
    }

}