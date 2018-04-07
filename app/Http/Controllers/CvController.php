<?php

namespace App\Http\Controllers;

use App\Cv;
use App\Experience;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Http\Requests\cvRequest;
use Auth;
use Illuminate\Http\UploadedFile;
class CvController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        if(Auth::user()->is_admin){
            $listCv = Cv::all(); //List of all cv
        }
        else{
            $listCv= Auth::user()->cvs;
            //$listCv = Cv::where('user_id',Auth::user()->id)->get(); //List of cv created by connected user
        }


        return view('cv.index',['cvs' => $listCv]);
    }

    public function create(){
        //$this->authorize('create');

        return view('cv.create');
    }

    public function store(cvRequest $request){
        $cv = new Cv();
        $cv->name = $request->input('name');
        $cv->presentation = $request->input('presentation');
        $cv->user_id = Auth::user()->id;

        //Upload image
        if ($request->hasFile('image')){
            $cv->photo=$request->image->store('images');
        }

        $cv->save();
        session()->flash('success','Le Cv a été bien enregistré !');
        return redirect('cvs');
    }

    public function edit($id){
        $cv = Cv::find($id);
        $this->authorize('update',$cv);
        return view('cv.edit',['cv'=>$cv]);
    }

    public function update(cvRequest $request,$id){
        $cv = Cv::find($id);
        $cv->name=$request->input('name');
        $cv->presentation=$request->input('presentation');
        if ($request->hasFile('image')){
            $cv->photo=$request->image->store('images');
        }
        $cv->save();
        session()->flash('success','Le Cv a été bien modifié !');
        return redirect('cvs');
    }

    public function destroy($id){
        $cv = Cv::find($id);
        $this->authorize('delete',$cv);

        $cv->delete();
        session()->flash('success','Le Cv a été bien supprimer !');
        return redirect('cvs');
    }


    public function show($id){
        $cv = Cv::find($id);
        $data = [];
        $data['cv']=$cv;

        return view('cv.show',$data);
    }

    public function getExperiences(){
        $experiences = Experience::all();
        return $experiences;
    }
}
