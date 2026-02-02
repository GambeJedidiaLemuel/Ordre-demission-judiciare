@extends('layouts.template')

@section('content')
<style>
    @keyframes fadeSlideUp {
        0% {
            opacity: 0;
            transform: translateY(20px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }
    @keyframes pulseInfinite {
        0%, 100% {
            transform: scale(1);
            box-shadow: 0 6px 15px rgba(105, 105, 105, 0.1);
        }
        50% {
            transform: scale(1.03);
            box-shadow: 0 10px 20px rgba(24, 24, 24, 0.15);
        }
    }

    .card {
        background-color: #fff; 
        border: none;
        border-radius: 12px;
        cursor: default;
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        animation: fadeSlideUp 0.6s ease forwards;
        opacity: 0; 
        transition: color 0.3s ease;
    }

    .card:nth-child(1) { animation-delay: 0.1s; }
    .card:nth-child(2) { animation-delay: 0.3s; }
    .card:nth-child(3) { animation-delay: 0.5s; }

    .card.animated-infinite {
        animation: pulseInfinite 3s ease-in-out infinite;
        opacity: 1 !important; 
    }


    .card:hover {
        animation-play-state: paused !important;
        transform: translateY(-8px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, 0.18);
    }

    .card-title {
        color: #2d6a4f; 
        font-weight: 700;
        margin-bottom: 0.5rem;
        transition: color 0.3s ease;
    }

    .card:hover .card-title {
        color: #1b4332; 
    }

    .display-5 {
        color: #40916c; 
        font-weight: 900;
        transition: color 0.3s ease;
    }

    .card:hover .display-5 {
        color: #52b788; 
    }
</style>

<div class="row">
    @foreach ($stats as $key => $value)
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">{{ $titles[$key] }}</h5>
                    <h2 class="display-5">{{ $value }}</h2>
                </div>
            </div>
        </div>
    @endforeach
</div>

<script>
    // Quand le DOM est prêt, on ajoute la classe pour l'animation infinie
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.card');

        cards.forEach(card => {
            // On écoute la fin de l'animation fadeSlideUp
            card.addEventListener('animationend', (e) => {
                if (e.animationName === 'fadeSlideUp') {
                    card.classList.add('animated-infinite');
                }
            });
        });
    });
</script>
@endsection
