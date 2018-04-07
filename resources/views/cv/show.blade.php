@extends('layouts.app')

@section('content')
    <div class="container" id="app">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        Experiences
                        <button class="btn btn-sm btn-primary float-right"><i class="fa fa-plus"></i> Ajouter</button>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            <li class="list-group-item">
                                <h5 class="card-title">Special title treatment <button class="btn btn-sm btn-info float-right"><i class="fa fa-edit"></i> Modifier</button>
                                </h5>
                                <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Culpa eligendi enim, harum maiores mollitia odit quisquam sed tenetur. Harum, quo..</p>
                                <a href="#" class="btn btn-primary">Go somewhere</a>
                            </li>
                            <li class="list-group-item">
                                <h5 class="card-title">Special title treatment</h5>
                                <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Culpa eaque excepturi harum in itaque nostrum omnis qui ratione sed, voluptatem. Amet asperiores consectetur cumque eos iste quibusdam quidem soluta, vero.</p>
                                <a href="#" class="btn btn-primary">Go somewhere</a>
                            </li>
                            <li class="list-group-item">
                                <h5 class="card-title">Special title treatment</h5>
                                <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipisicing elit. A dolor hic ipsam iusto molestiae nihil, odit quas rerum tempore temporibus..</p>
                                <a href="#" class="btn btn-primary">Go somewhere</a>
                            </li>
                        </ul>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('scripts')
    <script src="{{ asset('js/vue.js') }}"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>

    <script>
            var app = new Vue({
                el: '#app',
                data: {
                    message: 'Hello Vue!'
                },
                methods:{
                    getExperiences : function () {
                        axios.get('http://localhost:8000/getExperiences')
                            .then(response => {
                            console.log(response)
                        }).catch(error=>{console.log(error)});

                    }
                }
            })

    </script>
@endsection