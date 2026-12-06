
<x-sidebar>
  <div class="school-reserve-page">
    <div class="school-reserve-card">

      <div class="school-setting-calendar">
        {!! $calendar->render() !!}
      </div>

      <div class="school-reserve-button">
        <input type="submit"
               class="btn btn-primary btn-sm"
               value="登録"
               form="reserveSetting"
               onclick="return confirm('登録してよろしいですか？')">
      </div>

    </div>
  </div>
</x-sidebar>
