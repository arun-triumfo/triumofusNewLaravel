<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;

class LeadController extends Controller
{
	public function index()
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			// Block access for specific user
			if(session('useremail') == 'rahul@triumfo.de'){
				$previousUrl = url()->previous();
				if($previousUrl && $previousUrl != url()->current()){
					return redirect()->back()->with('error', 'Access denied');
				}
				return redirect('admin-panel/dashboard')->with('error', 'Access denied');
			}
			
			$formType = request()->get('form_type');
			$query = Lead::orderBy('created_at', 'DESC');
			
			if ($formType) {
				$query->where('form_type', $formType);
			}
			
			$leads = $query->paginate(50);
			$formTypes = Lead::select('form_type')->distinct()->pluck('form_type');
			$totalLeads = Lead::count();
			
			return view('admin.view-leads', compact('leads', 'formTypes', 'formType', 'totalLeads'));
		}
	}
	
	public function viewLead($id)
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			// Block access for specific user
			if(session('useremail') == 'rahul@triumfo.de'){
				$previousUrl = url()->previous();
				if($previousUrl && $previousUrl != url()->current()){
					return redirect()->back()->with('error', 'Access denied');
				}
				return redirect('admin-panel/dashboard')->with('error', 'Access denied');
			}
			
			$lead = Lead::findOrFail($id);
			return view('admin.view-lead-detail', compact('lead'));
		}
	}
	
	public function deleteLead($id)
	{
		if(empty(session('useremail'))){
		   return redirect('admin-panel'); 
		}else{
			// Block access for specific user
			if(session('useremail') == 'rahul@triumfo.de'){
				$previousUrl = url()->previous();
				if($previousUrl && $previousUrl != url()->current()){
					return redirect()->back()->with('error', 'Access denied');
				}
				return redirect('admin-panel/dashboard')->with('error', 'Access denied');
			}
			
			$lead = Lead::findOrFail($id);
			$lead->delete();
			return redirect('admin-panel/view-leads')->with('deltesuccess', 'Lead deleted successfully!');
		}
	}
}

