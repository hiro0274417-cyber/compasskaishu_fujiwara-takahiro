
<x-sidebar>
  <div class="w-100 d-flex justify-content-center align-items-center" style="height: 100dvh; padding: 20px 0; box-sizing: border-box;">
    <div class="w-75 bg-white rounded shadow p-3 d-flex flex-column" style="height: 100%; min-height: 0;">
      <div class="calendar-card-body flex-grow-1" style="min-height: 0;">
        {!! $calendar->render() !!}
      </div>
      <div class="adjust-table-btn mx-auto text-right pt-3" style="width: 95%;">
        <input type="submit" class="btn btn-primary btn-sm" value="登録" form="reserveSetting" onclick="return confirm('登録してよろしいですか？')">
      </div>
    </div>
  </div>
</x-sidebar>
