<?php
//   Base Controller to loads models and views
  class Controller {
    public function model($model){
      require_once '../app/models/' . $model . '.php';
      return new $model();
    }

    public function view($view, $data = []){
    // This tells you EXACTLY where the computer is looking
    $file = '../app/views/' . $view . '.php';
    if(file_exists($file)){
        require_once $file;
    } else {
        die('The system is looking for: ' . $file . ' but it is missing!');
    }
}
  }