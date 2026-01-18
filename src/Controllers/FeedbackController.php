<?php

// Arquivo: src/Controllers/FeedbackController.php

namespace App\Controllers;

use App\Models\Feedback;

class FeedbackController
{
    public function create()
    {
        require_once __DIR__ . '/../Views/feedback/create.php';
    }

  
    public function store()
    {
        $feedback = new Feedback();
        $feedback->nome = $_POST['nome']; 
        $feedback->mensagem = $_POST['mensagem'];

        $feedback->save();

       
        require_once __DIR__ . '/../Views/feedback/success.php';
    }

    public function index()
    {
        $feedbacks = Feedback::findAll();
        require_once __DIR__ . '/../Views/feedback/index.php';
    }

   
    public function delete($id)
    {
        Feedback::delete($id);
        header('Location: index.php?action=feedback-index');
        exit;
    }
}