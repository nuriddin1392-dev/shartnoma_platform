<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ContractSubmitController extends Controller
{
    public function submit(Request $request)
    {
        $data = $request->validate([
            'last_name' => 'required',
            'first_name' => 'required',
            'father_name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
            'passport' => 'required',
            'address' => 'required',
            'jshshir' => 'required',
            'course_id' => 'required|exists:courses,id',
        ]);

        $course = Course::find($data['course_id']);

        $contract = Contract::create([
            'full_name' => $data['last_name'].' '.$data['first_name'].' '.$data['father_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'passport_details' => $data['passport'],
            'address' => $data['address'],
            'jshshir' => $data['jshshir'],
            'course_id' => $course->id,
            'course_name' => $course->name,
            'course_price' => $course->price,
            'contract_number' => 'QT'.time(),
            'status' => 0,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Maʼlumotlar qabul qilindi!',
            'payment_url' => url('https://checkout.paycom.uz/')
        ]);
    }
}
