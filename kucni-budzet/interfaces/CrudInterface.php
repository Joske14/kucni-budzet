<?php
interface CrudInterface {
    public function create($data);
    public function read();
    public function delete($id);
}
?>