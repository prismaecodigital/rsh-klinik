@extends('layouts.app')

@section('content')
    <x-sections.hero :hero="$hero" />
    <x-sections.trust :trust="$trust" />
    <x-sections.services-tabs :services="$services" />
    <x-sections.doctor-schedule :doctors="$doctors" />
    <x-sections.why-choose-us :why-us="$whyUs" />
    <x-sections.faq :faq="$faq" />
    <x-sections.location :location="$location" :contact="$contact" />
@endsection
