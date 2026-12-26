.skin-blue-light .main-header .navbar,
.skin-blue-light .main-header .logo,
.content-wrapper .btn-primary { background: #285dec; border-color: #285dec }
.skin-blue-light .main-header .logo:hover,
.content-wrapper .btn-primary:hover { background: #224fcc }
.skin-blue-light .sidebar-menu>li.active>a { background: #edf2ff; color: #234cc2 }
.content-wrapper { color: #172849; background: #f5f7fb }
.content-wrapper .btn { border-radius: 7px }
.content-wrapper .box { border-radius: 10px }
.content-wrapper .table td, .content-wrapper .box-body { overflow-wrap: anywhere }
.content-wrapper .box.box-primary { border-top-color: #285dec }
.forum-counts, .forum-lists { display: grid; gap: 16px; grid-template-columns: repeat(3, minmax(0, 1fr)) }
.forum-lists { grid-template-columns: repeat(2, minmax(0, 1fr)); align-items: start }
.forum-count, .forum-list { background: #fff; border: 1px solid #e0e7f2; border-radius: 14px }
.forum-count { display: flex; padding: 18px; align-items: center; gap: 14px; color: #495978 }
.forum-count strong { display: block; font-size: 24px; line-height: 1.2; color: #172849 }
.forum-count i:first-child, .forum-edit { background: #edf2ff; color: #285dec; border-radius: 12px; text-align: center }
.forum-count i:first-child { width: 46px; line-height: 46px; font-size: 21px }
.forum-count i:last-child { margin-left: auto; font-size: 18px }
.forum-count:hover { border-color: #285dec; color: #285dec }
.forum-links { display: flex; gap: 8px; margin: 18px 0; flex-wrap: wrap }
.forum-list h2 { font-size: 18px; font-weight: 600; padding: 18px; margin: 0 }
.forum-entry { display: flex; gap: 12px; padding: 14px 18px; border-top: 1px solid #e9edf4; align-items: center; justify-content: space-between; overflow-wrap: anywhere }
.forum-subject { font-weight: 600; font-size: 15px; color: #172849 }
.forum-entry small { display: block; color: #576580; margin-top: 4px }
.forum-entry small b { color: #214abd }
.forum-edit { flex: 0 0 32px; line-height: 32px; border-radius: 8px }
.forum-edit:hover { background: #285dec; color: #fff }
.forum-versions { font-size: 13px; color: #576580; margin: 16px 0 }
@media (max-width: 930px) {
    .forum-counts, .forum-lists { grid-template-columns: minmax(0, 1fr); gap: 10px }
    .forum-count { padding: 10px 14px }
    .forum-count i:first-child { width: 32px; line-height: 32px; font-size: 16px }
    .forum-count strong { display: inline-block; font-size: 16px; margin-left: 8px }
}
