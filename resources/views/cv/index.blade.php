@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-md-9 h1">La liste de mes cv</div>
                    <div class="col-md-3 float-right">
                        <a class="btn btn-info" href="{{url('cvs/create')}}">Nouveau CV <i class="fas fa-plus"></i></a>
                    </div>

                <div class="row">
                    @foreach($cvs as $cv)
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 mt-2">
                            <div class="card" style="width:100%">
                                <img class="card-img-top" src="{{asset('storage/'.$cv->photo)}}" alt="{{$cv->name}}" style="width:100%">
                                <div class="card-body">
                                    <h4 class="card-title">{{$cv->name}}</h4>
                                    <p class="card-text">{{$cv->presentation}}</p>
                                    <form action="{{url('cvs/'.$cv->id)}}" method="post">
                                        {{csrf_field()}}
                                        {{method_field('DELETE')}}
                                        <div class="">
                                            @can('view',$cv)
                                            <a href="{{url('cvs/'.$cv->id)}}" class="btn btn-primary"><i class="fa fa-eye"></i></a>
                                            @endcan
                                            @can('update',$cv)
                                            <a href="{{url('cvs/'.$cv->id.'/edit')}}" class="btn btn-success"><i class="fa fa-edit"></i></a>
                                            @endcan
                                            @can('delete',$cv)
                                            <button type="submit" onclick="return confirm('voulez vous vraiment supprimer ce cv ?')" class="btn btn-danger"><i class="far fa-trash-alt"></i></button>
                                            @endcan
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>
@endsection