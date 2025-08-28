<?php

namespace App\Http\Controllers\Backend\StudentCard;

use Dompdf\Dompdf;
use Dompdf\Options;
use App\Exports\EnrollmentExport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Enrollment\Enrollment;
use App\Templates\PreviewStudentCard;
use Service\Backend\StudentCard\Service;
use Illuminate\Http\Request; // Make sure this import is correct
//use Barryvdh\DomPDF\Facade as PDF; // Make sure this line is correct

class StudentCardController extends Controller
{
    private $base_path = "pages.studentcard.";
    private $studentCardService;

    public function __construct(Service $studentCardService)
    {
        $this->studentCardService = $studentCardService;
    }

    public function index()
    {
        $cardLists = $this->studentCardService->showCardList();
        return view($this->base_path.'index', compact('cardLists'));
    }

    public function generateCard($id)
    {

        // dd(file_exists(public_path('image/uni-logo.png')));

        // Fetch student card data
        $studentCard = $this->studentCardService->generateCard($id);

        // Store generated card ID in session
        $generatedCards = session()->get('generated_cards', []);
        $generatedCards[] = $id;
        session()->put('generated_cards', $generatedCards);

        // Load view for PDF generation
        $html = view('pages.studentcard.generate', compact('studentCard'))->render();

        // Extract specific sections from the rendered HTML
        $dom = new \DOMDocument();
        @$dom->loadHTML($html);

        $xpath = new \DOMXPath($dom);
        $firstStudentCardFrame = $xpath->query("//div[contains(@class, 'student-card-frame')][1]")->item(0);
        $newStudentCardFrame = $xpath->query("//div[contains(@class, 'student-card-frame')][2]")->item(0);

        $content = '';
        if ($firstStudentCardFrame) {
            $content .= $dom->saveHTML($firstStudentCardFrame);
        }
        if ($newStudentCardFrame) {
            $content .= $dom->saveHTML($newStudentCardFrame);
        }

        // Include the simplified CSS styles inline or as a style block
        $styles = '
            <style>
                .student-card-frame {
                    width: 575px;
                    height: 350px;
                    border: 2px solid #ddd;
                    padding: 20px;
                    border-radius: 15px;
                    background: #f8f9fa;
                    margin-bottom: 20px;
                    overflow: hidden;
                    position: relative;
                }
                .student-card-frame .card-title {
                    font-weight: bold;
                    color: #007bff;
                }
                .student-card-frame hr {
                    border-top: 1px solid #007bff;
                }
                .student-card-frame .card-text strong {
                    color: #343a40;
                }
                .university-info {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                .university-info img,
                .photo-container img {
                    max-width: 100px;
                    height: 100px;
                    background: #e0e0e0;
                    border: 2px dashed #ccc;
                    border-radius: 10px;
                    margin-right: 10px;
                }
                .university-info h4, .university-info h5, .university-info h6 {
                    margin: 0;
                    color: #343a40;
                }
                .university-info h4 {
                    font-size: 1.5rem;
                    font-weight: bold;
                }
                .university-info h5 {
                    font-size: 1.25rem;
                }
                .university-info h6 {
                    font-size: 1rem;
                }
                .photo-container {
                    flex-shrink: 0;
                    margin-left: 20px;
                }
                .details-container {
                    flex-grow: 1;
                    margin-top: -5px;
                }
                .details-container table {
                    margin-bottom: 0;
                    width: 100%;
                }
                .details-container th, .details-container td {
                    vertical-align: top;
                    padding: 5px;
                    border: none;
                }
                .signature-rector img {
                    display: none; /* Hide the rector signature image */
                }
                .signature-rector {
                    text-align: right; /* Align text to the right */
                }
            </style>
        ';

        // Combine the styles and content
        $htmlContent = '
            <!DOCTYPE html>
            <html>
            <head>
                ' . $styles . '
            </head>
            <body>
                ' . $content . '
            </body>
            </html>
        ';

        // Generate the PDF
        $pdf = new Dompdf();
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $pdf->setOptions($options);

        $pdf->loadHtml($htmlContent);
        $pdf->setPaper('A4', 'portrait');
        $pdf->render();

        // Output the generated PDF (inline view or download)
        $pdf->stream('student_card.pdf');

        // Redirect back to the list page
        return redirect()->route('student-card.index')->with('status', 'Card generated successfully!');
    }






    public function previewCard($id)
    {
        $studentCard = $this->studentCardService->previewCard($id);
        // return (new PreviewStudentCard($studentCard))->generate();
        return view($this->base_path.'preview', ['studentCard' => $studentCard]);
    }


    public function filter(Request $request)
{
    // Get filter inputs
    $academicYear = $request->input('academic_year');
    $academicLevel = $request->input('academic_level');

    // Call service method with filters
    $cardLists = $this->studentCardService->filterCardList($academicYear, $academicLevel);

    return view($this->base_path.'index', compact('cardLists'));
}

    public function export(Request $request)
    {
        $academicYear = $request->input('academic_year');
        $academicLevel = $request->input('academic_level');
        $query = Enrollment::query()
        ->join('academic_years', 'enrollments.academic_year_id', '=', 'academic_years.id')
        ->join('academic_levels', 'enrollments.academic_level_id', '=', 'academic_levels.id')
        ->select('enrollments.*');

        if ($academicYear) {
            $query->where('academic_years.name', 'like', "%$academicYear%");
        }
        if ($academicLevel) {
            $query->where('academic_levels.level_name', 'like', "%$academicLevel%");
        }

        $enrollments = $query->get();
        
        return Excel::download(new EnrollmentExport($enrollments), 'enrollment_reports.xlsx');
    }

}
