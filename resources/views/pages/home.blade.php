@extends('layouts.app')

@section('title', 'Amalhabit')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Islam</p>
        <h1>Amalhabit</h1>
        <p>Amalhabit checks one daily amal, the streak you are keeping, and the day that streak broke.</p>
        <p>3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Amal</a></div>
        <ul><li><strong>Amal</strong> — recorded on each amal row.</li><li><strong>Day</strong> — recorded on each amal row.</li><li><strong>Kept</strong> — recorded on each amal row.</li><li><strong>Streak</strong> — recorded on each amal row.</li><li><strong>Streak broke</strong> — recorded on each amal row.</li><li><strong>Category</strong> — recorded on each amal row.</li><li><strong>Note</strong> — recorded on each amal row.</li></ul>
    </div>
</section>
@endsection
