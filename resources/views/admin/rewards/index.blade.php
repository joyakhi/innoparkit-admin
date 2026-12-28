@extends('layouts.app')
@section('title','Reward System')
@section('content')
<div class="adm-head"><div><h1>Reward System</h1>
<p>Writers earn <b>${{ number_format($rate,2) }} per 1,000 pageviews</b> on their published posts. Minimum payout ${{ number_format($minPayout,2) }}.</p></div></div>
<div class="adm-grid" style="grid-template-columns:repeat(auto-fit,minmax(160px,1fr));margin-bottom:1.2rem">
 @foreach([['My Published Posts',$mine['posts']],['My Pageviews',number_format($mine['views'])],
  ['Total Earned','$'.number_format($mine['earned'],2)],['Paid Out','$'.number_format($mine['paid'],2)],
  ['Balance','$'.number_format($mine['balance'],2)]] as [$l,$v])
 <div class="card"><div class="card-body"><p class="adm-hint" style="margin:0">{{ $l }}</p>
 <p style="font-size:1.5rem;font-weight:800;margin:.2rem 0">{{ $v }}</p></div></div>
 @endforeach
</div>
@unless($isWriter)
<div class="card" style="overflow-x:auto;margin-bottom:1.2rem">
 <div class="card-body"><h2 class="adm-section-title"><span id="earnings">Writer Earnings</span></h2></div>
 @if($writers->isEmpty())<div class="adm-empty">No writers yet. Approve applications in Writer Applications.</div>@else
 <table class="adm-table"><thead><tr><th>Writer</th><th>Posts</th><th>Pageviews</th><th>Earned</th><th>Paid</th><th>Balance</th><th>Record Payout</th></tr></thead>
 <tbody>@foreach($writers as $w)<tr>
 <td><b>{{ $w['user']->name }}</b><br><small>{{ $w['user']->email }}</small></td>
 <td>{{ $w['posts'] }}</td><td>{{ number_format($w['views']) }}</td>
 <td>${{ number_format($w['earned'],2) }}</td><td>${{ number_format($w['paid'],2) }}</td>
 <td><b>${{ number_format($w['balance'],2) }}</b></td>
 <td><form method="POST" action="{{ route('admin.rewards.payout') }}" style="display:flex;gap:.4rem">
  @csrf <input type="hidden" name="user_id" value="{{ $w['user']->id }}">
  <input name="amount" type="number" step="0.01" min="0.01" value="{{ max(0,$w['balance']) }}" class="adm-input" style="width:6.5rem">
  <button class="btn btn-primary btn-sm">Pay</button></form></td>
 </tr>@endforeach</tbody></table>@endif
</div>
<div class="card" style="margin-bottom:1.2rem"><div class="card-body">
 <h2 class="adm-section-title">Reward Settings</h2>
 <form method="POST" action="{{ route('admin.rewards.settings') }}" class="adm-row adm-row-2" style="align-items:end;margin-top:1rem">
  @csrf @method('PUT')
  <div><label class="adm-label">Rate per 1,000 pageviews ($)</label>
  <input name="reward_rate_per_1000" type="number" step="0.01" min="0" value="{{ $rate }}" class="adm-input"></div>
  <div><label class="adm-label">Minimum payout ($)</label>
  <input name="reward_min_payout" type="number" step="0.01" min="0" value="{{ $minPayout }}" class="adm-input"></div>
  <div><button class="btn btn-primary">Save Settings</button></div>
 </form>
</div></div>
@endunless
<div class="card" style="overflow-x:auto">
 <div class="card-body"><h2 class="adm-section-title"><span id="payouts">Payout History</span></h2></div>
 @if($payouts->isEmpty())<div class="adm-empty">No payouts yet.</div>@else
 <table class="adm-table"><thead><tr><th>Writer</th><th>Amount</th><th>Status</th><th>Note</th><th>Date</th></tr></thead>
 <tbody>@foreach($payouts as $p)<tr>
 <td>{{ $p->user?->name }}</td><td>${{ number_format($p->amount,2) }}</td>
 <td><span class="badge badge-green">{{ ucfirst($p->status) }}</span></td>
 <td>{{ $p->note ?? '—' }}</td><td>{{ optional($p->paid_at)->format('M j, Y') }}</td>
 </tr>@endforeach</tbody></table>@endif
</div>
@endsection
