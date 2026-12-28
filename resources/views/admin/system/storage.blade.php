@extends('layouts.app')
@section('title','Storage')
@section('content')
<div class="adm-head"><div><h1>Storage</h1><p>Disk usage of uploads, images, database and cache.</p></div>
<a class="btn btn-primary" href="{{ route('admin.backup.download') }}">⬇ Download Database Backup</a></div>
<div class="card" style="overflow-x:auto"><table class="adm-table">
<thead><tr><th>Area</th><th>Files</th><th>Size</th></tr></thead>
<tbody>@foreach($rows as $r)<tr>
<td><b>{{ $r['label'] }}</b><br><small>{{ $r['path'] }}</small></td>
<td>{{ number_format($r['files']) }}</td>
<td>{{ $r['size']>=1048576 ? number_format($r['size']/1048576,2).' MB' : number_format($r['size']/1024,1).' KB' }}</td>
</tr>@endforeach
<tr><td><b>Database file</b></td><td>1</td>
<td>{{ $dbSize>=1048576 ? number_format($dbSize/1048576,2).' MB' : number_format($dbSize/1024,1).' KB' }}</td></tr>
@if($total>0)<tr><td><b>Server disk</b></td><td>—</td>
<td>{{ number_format($free/1073741824,2) }} GB free of {{ number_format($total/1073741824,2) }} GB</td></tr>@endif
</tbody></table></div>
@endsection
