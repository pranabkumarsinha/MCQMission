<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class mpdfController extends Controller
{
    public function index()
    {
        $vars = array();
        $vars['title'] = 'Page Title';
        $vars['content'] = 'This is an example of displaying content in the view file';
        //dd('here');
        return $this->getView('view_file.php', $vars);
    }

    public function getView($viewFile, $vars = NULL)
    {
        // Extract the variables to be used by the view
        if (!is_null($vars)) {
            extract($vars);
        }

        ob_start();

        include_once $viewFile;

        $view = ob_get_contents();

        ob_end_clean();

        return $this->generateWithmPDF($view);
    }

    protected function generateWithmPDF($content)
    {
        $mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => 'A4-P']);
        $mpdf->setFooter('{PAGENO}');
        $mpdf->WriteHTML($content);
        $mpdf->Output();
        exit;
    }
}
