<h2 class="our-branches-title">Conheça as nossas unidades</h2>

@php
    $agenciesCount = count($agencies);
@endphp

<div class="branches-group main-carousel-style d-lg-block d-none">
    @foreach($agencies as $key => $agency)
        @if($key % 2 === 0)
        <div class="branches-item">
        @endif
            <div class="branch-item-block" data-route="{{ route('site.agencies.show', $agency->id) }}">
                <div class="branch-item-inner">
                    <div class="branch-item-img">
                        <img src="{{ $agency->photo }}" alt="">
                    </div>
                    <div class="brach-item-text">
                        <h3 class="branch-card-title">{{ $agency->name }}</h3>
                        <p class="branch-card-info">
                        Ver informações 
                        <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.9585 9.5H15.0418" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.5 3.95825L15.0417 9.49992L9.5 15.0416" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </p>
                    </div>
                </div>                
            </div>
        @if(($key + 1) % 2 === 0 || ($key + 1) === $agenciesCount)
        </div>
        @endif
    @endforeach
</div>

<div class="branches-group-mobile d-lg-none d-flex flex-column">
@foreach($agencies as $key => $agency)
    <div class="branch-item-block" data-route="{{ route('site.agencies.show', $agency->id) }}">
    <div class="branch-item-inner">
        <div class="branch-item-img">
        <img src="{{ $agency->photo }}" alt="">
        </div>
        <div class="brach-item-text">
        <h3 class="branch-card-title">{{ $agency->name }}</h3>
        <p class="branch-card-info"> 
            Ver informações
            <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M3.9585 9.5H15.0418" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><path d="M9.5 3.95825L15.0417 9.49992L9.5 15.0416" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </p>
        </div>
    </div>                
    </div>
@endforeach
</div>