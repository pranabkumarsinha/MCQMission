<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\AttendanceVerify;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Exports\AttendanceExport;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $subjects = Subject::all();
        $today = date('d-m-Y');
        $date_1 = date('d-m-Y', strtotime("-1 days"));
        $date_2 = date('d-m-Y', strtotime("-2 days"));
        $date_3 = date('d-m-Y', strtotime("-3 days"));
        $date_4 = date('d-m-Y', strtotime("-4 days"));
        $date_5 = date('d-m-Y', strtotime("-5 days"));

        $dates = array($today, $date_1, $date_2, $date_3, $date_4, $date_5);

        return view('attendance.register')->with('subjects', $subjects)->with('dates', $dates);
    }

    public function post(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'roll_no' => 'required',
            'email' => 'required',
            'subject_code' => 'required',
            'attendance_date' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)
                ->withInput();
        }

        $data = $request->all();
        $attendance = Attendance::where('roll_no', $data['roll_no'])->where('subject_code', '=', $data['subject_code'])->whereDate('attendance_date', '=', date("Y-m-d", strtotime($data['attendance_date'])))->first();
        if ($attendance != null) {
            return redirect()->route('attendance.index')->with('message', 'This roll no is already registered.');
        }
        $createAttendance = $this->create($data);

        $token = Str::random(64);

        AttendanceVerify::create([
            'student_id' => $createAttendance->id,
            'token' => $token
        ]);

        Mail::send('email.attendanceVerificationEmail', ['token' => $token], function($message) use($request){
            $message->to($request->email);
            $message->subject('Email Verification Mail');
        });

        return redirect()->route('attendance.index')->with('message', 'A Verification link is sent to your email');

    }

    public function create(array $data)
    {
        return Attendance::create([
            'name' => $data['name'],
            'roll_no' => $data['roll_no'],
            'email' => $data['email'],
            'subject_code' => $data['subject_code'],
            'attendance_date' => date("Y-m-d", strtotime($data['attendance_date'])),
        ]);
    }

    public function verifyAttendance($token)
    {
        $verifyAttendance = AttendanceVerify::where('token', $token)->first();

        $message = 'Sorry your email cannot be identified.';

        //dd($verifyAttendance);
        if(!is_null($verifyAttendance) ){
            $attendance = $verifyAttendance->attendance;

            if(!$attendance->is_email_verified) {
                $verifyAttendance->attendance->is_email_verified = 1;
                $verifyAttendance->attendance->save();
                $message = "Your e-mail is verified. Your attendance is Registered";
            } else {
                $message = "Your have already registered.";
            }
        }

        return redirect()->route('attendance.index')->with('message', $message);
    }

    public function exportAttendanceView()
    {
        $subjects = Subject::all();
        return view('exportAttendance')->with('subjects', $subjects);
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function exportAttendance(Request $request)
    {
        return Excel::download(new AttendanceExport($request), 'attendance.xlsx');
    }

}
