@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <form action="{{ url('cvs/'.$cv->id) }}" method="post" enctype='multipart/form-data'>
                    {{ csrf_field() }}
                    {{method_field('PUT')}}
                    <div class="form-group">
                        <label for="name">Nom</label>
                        <input type="text" value="{{old('name',$cv->name)}}" autocomplete="off" name="name"
                               class="form-control @if($errors->get('name')) is-invalid @endif">
                        @if (count($errors->get('name')))
                            @foreach($errors->get('name') as $error)
                                <div class="invalid-feedback">{{ $error }}</div>
                            @endforeach
                        @endif
                    </div>
                    <div class="form-group">
                        <label for="presentation">Présentation</label>
                        <textarea  name="presentation" class="form-control @if($errors->get('presentation')) is-invalid @endif">{{old('presentation',$cv->presentation)}}</textarea>

                           @if (count($errors->get('presentation')))
                            @foreach($errors->get('presentation') as $error)
                                <div class="invalid-feedback">{{ $error }}</div>
                            @endforeach
                        @endif
                    </div>
                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" class="form-control" name="image" placeholder="Choissiez une image">
                    </div>
                    <div class="form-group">
                        <input type="submit" value="Modifier" class="form-control btn btn-primary">
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection