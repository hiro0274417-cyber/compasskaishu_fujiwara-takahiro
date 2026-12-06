
<x-sidebar>
  <div class="reserve-detail-page">

    <p class="reserve-detail-title">
      {{ \Carbon\Carbon::parse($date)->format('Y年m月d日') }}
      <span class="ml-3">{{ $part }}部</span>
    </p>

    <div class="reserve-detail-card">
      <table class="table reserve-detail-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>名前</th>
            <th>場所</th>
          </tr>
        </thead>

        <tbody>
          @foreach($reservePersons as $reserve)
            @foreach($reserve->users as $user)
              <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->over_name }} {{ $user->under_name }}</td>
                <td>リモート</td>
              </tr>
            @endforeach
          @endforeach
        </tbody>
      </table>
    </div>

  </div>
</x-sidebar>
