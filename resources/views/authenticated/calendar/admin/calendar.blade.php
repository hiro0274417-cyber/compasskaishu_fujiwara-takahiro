
<x-sidebar>
  <div class="school-reserve-page">
    <div class="school-reserve-card">
      <p class="school-reserve-title">
        {{ $calendar->getTitle() }}
      </p>

      <div class="school-reserve-calendar school-confirm-calendar">
        {!! $calendar->render() !!}
      </div>
    </div>
  </div>
</x-sidebar>
