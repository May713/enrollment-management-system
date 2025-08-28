<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
  <style>
    .text-middle {
        text-align: center;
    }

    .verticle-center {
        vertical-align: middle
    }
</style>
</head>
<body style="font-family: 'Pyidaungsu';">
  <table style="border-collapse: collapse; border: 1px solid black;">
    <thead>
    <tr>
        <th colspan="9" style="height:50px; text-align:center; vertical-align: middle;">
            <p><b>Student Card List</b></p>
        </th>
    </tr>
      <tr class="bg-primary text-white">
        <th style="height:70px; vertical-align: middle; border: 1px solid black;"><b>No.</b></th>
        <th style="text-align:center; vertical-align: middle; border: 1px solid black;"><b>Student Name</b></th>
        <th style="text-align:center; vertical-align: middle; border: 1px solid black;"><b>Academic Year</b></th>
        <th style="text-align:center; vertical-align: middle; border: 1px solid black;"><b>Academic Level</b></th>
        <th style="text-align:center; vertical-align: middle; border: 1px solid black;"><b>Academic Program</b></th>
        <th style="text-align:center; vertical-align: middle; border: 1px solid black;"><b>Student Roll No</b></th>
        <th style="text-align:center; vertical-align: middle; border: 1px solid black;"><b>Student NRC</b></th>
        <th style="text-align:center; vertical-align: middle; border: 1px solid black;"><b>Father Name</b></th>
        <th style="text-align:center; vertical-align: middle; border: 1px solid black;"><b>Student Address</b></th>
      </tr>
    </thead>
    <tbody>
      @foreach($enrollments as $index => $enrollment)
      <tr>
        <td style="height:50px; text-align:center; vertical-align: middle; border: 1px solid black;">{{ $index + 1 }}</td>
        <td style="text-align:center; border: 1px solid black; border-collapse: collapse;vertical-align: middle;padding: 5px;">
            {{ isset($enrollment->student->name) ? $enrollment->student->name : '' }}</td>
        <td style="text-align:center; border: 1px solid black; border-collapse: collapse;vertical-align: middle;padding: 5px;">
            {{ isset($enrollment->academicYear->name) ? $enrollment->academicYear->name : '' }}</td>
        <td style="text-align:center; border: 1px solid black; border-collapse: collapse;vertical-align: middle;padding: 5px;">
            {{ isset($enrollment->academicLevel->level_name) ? $enrollment->academicLevel->level_name : '' }}</td>
        <td style="text-align:center; border: 1px solid black; border-collapse: collapse;vertical-align: middle;padding: 5px;">
            {{ isset($enrollment->academicProgram->name) ? $enrollment->academicProgram->name : '' }}</td>
        <td style="text-align:center; border: 1px solid black; border-collapse: collapse;vertical-align: middle;padding: 5px;">
            {{ isset($enrollment->roll_no) ? $enrollment->roll_no : '' }}</td>
        <td style="text-align:center; border: 1px solid black; border-collapse: collapse;vertical-align: middle;padding: 5px;">
            {{ isset($enrollment->student->nrc_number) ? $enrollment->student->nrc_number : '' }}</td>
        <td style="text-align:center; border: 1px solid black; border-collapse: collapse;vertical-align: middle;padding: 5px;">
            {{ isset($enrollment->student->father->name) ? $enrollment->student->father->name : '' }}</td>
        <td style="text-align:center; border: 1px solid black; border-collapse: collapse;vertical-align: middle;padding: 5px;">
            {{ isset($enrollment->student->address) ? $enrollment->student->address : '' }}</td>
      </tr>
      @endforeach

    </tbody>
  </table>
</body>
</html>