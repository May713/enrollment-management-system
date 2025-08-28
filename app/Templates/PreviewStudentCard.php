<?php

namespace App\Templates;
use Carbon\Carbon;
use App\Traits\MPDFTrait;
use Illuminate\Support\Facades\File;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
class PreviewStudentCard
{
    protected $template;
    protected $mpdf;
    protected $studentCard;

    use MPDFTrait;

    public function __construct ($studentCard)
    {

        $this->template = File::get(storage_path('templates/preview_student_card.html'));

        $configs = [
            'margin_left' => 0.1,
            'margin_header' => 1,
            'margin_right' => 1,
            'margin_top' => 0.1,
            'margin_bottom' => 1,
            'defaultPageNumStyle' => 'myanmar'
        ];
        $this->mpdf = $this->mpdf($configs);
        $this->studentCard = $studentCard;
        $this->prepareCard();
        $this->mpdf->shrink_tables_to_fit = 0;
        $this->mpdf->keep_table_proportions = true;
        // $this->mpdf->SetHTMLHeader('{PAGENO}');
        $this->mpdf->AddPage('', '', 1);
    }

    protected function prepareCard ()
    {
        
        $pairs = array(
            
            'NAME' => $this->studentCard->student_name,
            'LEVEL_NAME' => $this->studentCard->academic_level_name,
            'PROGRAM_NAME' =>$this->studentCard->academic_program_name,
            'YEAR'=>$this->studentCard->academic_year_name,
            'ROLL_NO' =>$this->studentCard->student_roll_no,
            'NRC' =>$this->studentCard->student_nrc,
            'FATHER_NAME' =>$this->studentCard->father_name,
            'ADDRESS' =>$this->studentCard->student_address,
            'PHOTO'=>''
           
        );
        foreach ($pairs as $replacee => $replacer) {
            $this->template = str_replace("###" . $replacee . "###", $replacer, $this->template);
        }

    }

    public function generate ($string = null)
    {
        $this->mpdf->WriteHTML($this->template);
        $this->mpdf->Output($string);
        $this->mpdf->AddPage();
        return;
    }

    public function save()
    {
        $candidate_certificate_url = 'storage/candidate-certificate/student_card.pdf';

        $this->generate($candidate_certificate_url);

        
    }
}
