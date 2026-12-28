{{-- Logged-in user status for frontend chrome (company header + blog nav).
     Same session as admin — auth()->user() is shared across the whole app.
     Guest: Login + Become a Writer. Auth: avatar initials, name, role badge,
     dropdown (Dashboard / My Posts for writers / Profile / Logout). --}}
@once
<style>
.ip-user{position:relative;flex:none}
.ip-user-btn{display:flex;align-items:center;gap:.5rem;background:transparent;border:1px solid #e2e8f0;border-radius:999px;padding:.28rem .7rem .28rem .3rem;cursor:pointer;color:inherit;font:inherit;min-height:40px}
.dark .ip-user-btn{border-color:#334155}
.ip-user-btn:hover{background:#f1f5f9}.dark .ip-user-btn:hover{background:#1e293b}
.ip-user-ava{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#0284c7,#2563eb);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.8rem;flex:none}
.ip-user-name{font-weight:700;font-size:.88rem;max-width:9rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ip-user-role{font-size:.66rem;font-weight:800;letter-spacing:.04em;text-transform:uppercase;background:rgba(14,165,233,.14);color:#0369a1;padding:.16rem .5rem;border-radius:999px;white-space:nowrap}
.dark .ip-user-role{color:#7dd3fc}
.ip-user-caret{width:14px;height:14px;flex:none;opacity:.65}
.ip-user-menu{display:none;position:absolute;right:0;top:calc(100% + .5rem);z-index:90;min-width:13rem;background:#fff;color:#0f172a;border:1px solid #e2e8f0;border-radius:.9rem;box-shadow:0 18px 40px -14px rgba(2,6,23,.35);padding:.45rem;text-align:left}
.dark .ip-user-menu{background:#0f172a;color:#f1f5f9;border-color:#1e293b}
.ip-user.open .ip-user-menu{display:block}
.ip-user-head{padding:.55rem .7rem;border-bottom:1px solid #e2e8f0;margin-bottom:.35rem}
.dark .ip-user-head{border-bottom-color:#1e293b}
.ip-user-head b{display:block;font-size:.92rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.ip-user-head span{display:block;font-size:.78rem;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.dark .ip-user-head span{color:#94a3b8}
.ip-user-menu a,.ip-user-menu button{display:flex;width:100%;box-sizing:border-box;align-items:center;gap:.55rem;padding:.6rem .7rem;border-radius:.6rem;text-decoration:none;color:inherit;font:inherit;font-size:.9rem;font-weight:600;background:transparent;border:0;cursor:pointer;text-align:left;min-height:42px}
.ip-user-menu a:hover,.ip-user-menu button:hover{background:#f1f5f9}
.dark .ip-user-menu a:hover,.dark .ip-user-menu button:hover{background:#1e293b}
.ip-user-menu form{margin:0}
.ip-guest-links{display:flex;align-items:center;gap:.85rem;flex:none}
.ip-guest-links a{font-size:.88rem;font-weight:700;text-decoration:none;color:#475569;white-space:nowrap}
.dark .ip-guest-links a{color:#94a3b8}
.ip-guest-links a:hover{color:#0284c7}
/* Blog magazine nav (dark bar) variant — trigger contained inside bar:
   fixed 40px height, transparent (never the search button's blue),
   hover stays inside the pill, menu drops below the trigger. */
.ipb-nav .ip-user-btn{border-color:#334155;color:#fff;background:transparent!important;height:40px;max-height:40px;min-height:40px;padding:.28rem .55rem .28rem .3rem;box-sizing:border-box;align-self:center;line-height:1;overflow:hidden}
.ipb-nav .ip-user-btn:hover,.ipb-nav .ip-user.open .ip-user-btn{background:#1e293b!important}
.ipb-nav .ip-user-menu{top:calc(100% + .45rem);right:0;max-width:calc(100vw - 2rem);z-index:95}
.ipb-nav .ip-user-role{background:rgba(56,189,248,.18);color:#7dd3fc}
.ipb-nav .ip-guest-links a{color:#cbd5e1}
.ipb-nav .ip-guest-links a:hover{color:#fff}
.ipb-nav .ip-writer-link{display:none}/* already a blog-nav link */
@media(max-width:640px){
 .ip-user-name,.ip-user-role{display:none}
 .ip-user-btn{padding:.28rem}
 .ip-guest-links{gap:.6rem}
 .ip-guest-links .ip-writer-link{display:none}
 .ip-user-menu{min-width:12rem}
}
</style>
<script>
window.ipToggleUser=function(btn){var w=btn.closest('.ip-user');var open=w.classList.contains('open');
 document.querySelectorAll('.ip-user.open').forEach(function(e){e.classList.remove('open');
  e.querySelector('.ip-user-btn')?.setAttribute('aria-expanded','false')});
 if(!open){w.classList.add('open');btn.setAttribute('aria-expanded','true')}};
document.addEventListener('click',function(e){if(!e.target.closest('.ip-user'))
 document.querySelectorAll('.ip-user.open').forEach(function(el){el.classList.remove('open')})});
document.addEventListener('keydown',function(e){if(e.key==='Escape')
 document.querySelectorAll('.ip-user.open').forEach(function(el){el.classList.remove('open')})});
</script>
@endonce
@auth
 @php
  $u = auth()->user();
  $initials = collect(explode(' ', trim($u->name)))->filter()
   ->map(fn($w)=>mb_strtoupper(mb_substr($w,0,1)))->take(2)->implode('') ?: 'U';
  $role = $u->getRoleNames()->first() ?? 'User';
 @endphp
 <div class="ip-user" data-user-status>
  <button type="button" class="ip-user-btn" onclick="ipToggleUser(this)"
   aria-haspopup="true" aria-expanded="false" aria-label="Account menu for {{ $u->name }}">
   <span class="ip-user-ava" aria-hidden="true">{{ $initials }}</span>
   <span class="ip-user-name">{{ $u->name }}</span>
   <span class="ip-user-role">{{ $role }}</span>
   <svg class="ip-user-caret" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
  </button>
  <div class="ip-user-menu" role="menu">
   <div class="ip-user-head"><b>{{ $u->name }}</b><span>{{ $u->email }} · {{ $role }}</span></div>
   @can('dashboard.view')
   <a href="{{ route('admin.dashboard') }}" role="menuitem">📊 Dashboard</a>
   @endcan
   @role('Writer')
   <a href="{{ route('admin.posts.index') }}" role="menuitem">✍️ My Posts</a>
   <a href="{{ route('admin.posts.create') }}" role="menuitem">➕ Write a Post</a>
   @endrole
   <a href="{{ route('admin.profile') }}" role="menuitem">👤 Profile</a>
   <form method="POST" action="{{ route('logout') }}">@csrf
    <button type="submit" role="menuitem">🚪 Logout</button></form>
  </div>
 </div>
@endauth
@guest
 <span class="ip-guest-links" data-guest-links>
  <a href="{{ route('login') }}">Login</a>
  <a href="{{ route('writer.apply') }}" class="ip-writer-link">Become a Writer</a>
 </span>
@endguest
