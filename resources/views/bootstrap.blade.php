@extends('layouts.app')

@section('title', 'Bootstrap Example')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Bootstrap Grid Example</h1>

    <div class="row align-items-start">
        <div class="col-2 bg-warning border border-dark text-white">
            One of three columns
        </div>
        <div class="col-8 bg-primary border border-dark text-white">
            One of three columns
        </div>
        <div class="col-2 bg-light border border-dark text-dark">
            One of three columns
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-4 offset-2 bg-primary text-white p-3">
            Offset 2 from Left
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6 offset-lg-3">
            <h1 class="display-1">Display 1</h1>
            <h1 class="display-2">Display 2</h1>
            <h1 class="display-3">Display 3</h1>
            <h1 class="display-4">Display 4</h1>
            <h1 class="display-5">Display 5</h1>
            <h1 class="display-6">Display 6</h1>
        </div>
    </div>
</div>
@endsection
