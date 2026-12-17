from pathlib import Path as P
import re, shutil
def write(path,s):
    p=P(path);p.parent.mkdir(exist_ok=True,parents=True);p.write_text(s.strip()+'\n')
def read(p):return P(p).read_text()
src=P('writable/cache/phase-source')
if not src.exists():
    for d in ['app/Views','public/assets','app/Controllers']:
        shutil.copytree(d,src/d)
front={
'index':('Home','index',''),
'spaces':('Spaces','index','spaces'),'sansai':('Spaces','sansai','sansai'),
'artists':('Artists','index','artists'),'artist':('Artists','detail','artist'),
'journal':('Journal','index','journal'),'journal-detail':('Journal','detail','journal-detail'),
'events':('Events','index','events'),'exhibition-detail':('Events','exhibition','exhibition-detail'),
'book-event':('Events','book','book-event'),'book-visit':('Spaces','bookVisit','book-visit'),
'shop':('Shop','index','shop'),'checkout':('Shop','checkout','checkout'),
'wine':('Wine','index','wine'),'wine-detail':('Wine','detail','wine-detail'),
'contact':('Contact','index','contact'),'enquiry':('Contact','enquiry','enquiry'),
'register-interest':('Contact','registerInterest','register-interest'),
'privacy-pdpa':('Policies','privacy','privacy-pdpa'),'shipping-returns':('Policies','shipping','shipping-returns'),
'terms-of-sale':('Policies','terms','terms-of-sale'),'demo-settings':('Demo','settings','demo-settings')}
back={
'dashboard':('Dashboard','index','backend'),'adminsetting':('Dashboard','entry','backend/entry'),
'manage-artists':('Artists','index','backend/artists'),'artist-form':('Artists','form','backend/artists/form'),
'manage-arts':('Artworks','index','backend/artworks'),'manage-exhibitions':('Exhibitions','index','backend/exhibitions'),
'manage-journal':('Journal','index','backend/journal'),'journal-form':('Journal','form','backend/journal/form'),
'manage-content':('Content','index','backend/content'),'manage-spaces':('Spaces','index','backend/spaces'),
'manage-orders':('Orders','index','backend/orders'),'manage-customers':('Customers','index','backend/customers'),
'data-portability':('DataPortability','index','backend/data-portability'),'website-settings':('Settings','index','backend/settings')}
pages={**front,**back}
def convert(s):
    s=s.replace('${publicBase}journal-detail.html','journal-detail.html').replace('/backend/login.html','/backend/login')
    s=re.sub(r' *const isDemoBackend = .*?\n *const publicBase = .*?\n','',s)
    s=re.sub(r'(<code>)(?:/backend/)?([\w-]+)\.html',lambda m:m[1]+pages[m[2]][2],s)
    s=re.sub(r'(?<![\w-])(?:\.\./|/)?([\w-]+)\.html\b',lambda m:"<?= site_url('"+pages[m[1]][2]+"') ?>",s)
    s=re.sub(r'((?:src|href)=")(?:\.\./)?(assets/[\w./-]+)"',lambda m:m[1]+"<?= base_url('"+m[2]+"') ?>\"",s)
    return s
auth=read(src/'app/Controllers/Auth.php').replace('namespace App\\Controllers;', 'namespace App\\Controllers\\Backend;\n\nuse App\\Controllers\\BaseController;').replace("view('login')","view('backend/auth/login')").replace("return $this->dashboard();","return redirect()->to(site_url('backend'));")
auth=re.sub(r'    public function dashboard.*?\n    }\n\n','',auth,flags=re.S)
write('app/Controllers/Backend/Auth.php',auth)
for name in ['login','logout']:write('app/Views/backend/auth/'+name+'.php',read(src/('app/Views/'+name+'.php')))
routes="""<?php

use CodeIgniter\\Router\\RouteCollection;
use Config\\SitePages;

/** @var RouteCollection $routes */
"""
config="""<?php

namespace Config;

// Legacy names are used only for redirects and offline demo exports.
final class SitePages
{
"""
for area,group in [('frontend',front),('backend',back)]:
    admin=area=='backend'
    old='backend' if admin else 'storefront'
    controllers={}
    config+="    public const "+area.upper()+" = [\n"
    if admin:
        routes+=r"""
$routes->group('backend', ['namespace' => 'App\Controllers\Backend'], static function (RouteCollection $routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::authenticate');
});

$routes->group('backend', ['namespace' => 'App\Controllers\Backend', 'filter' => 'admin'], static function (RouteCollection $routes) {
    $routes->post('logout', 'Auth::logout');
"""
    else:routes+=r"""
$routes->group('', ['namespace' => 'App\Controllers\Frontend'], static function (RouteCollection $routes) {
"""
    for page,(mod,method,path) in group.items():
        url=(path[8:] if admin else path) or '/'
        opt=", ['filter' => 'admin']" if page=='demo-settings' else ''
        routes+=f"    $routes->get('{url}', '{mod}::{method}'{opt});\n"
        template=area+'/'+mod.lower()+'/'+method
        config+=f"        '{page}' => ['{path}', '{template}'],\n"
        controllers.setdefault(mod,[]).append(f"""    public function {method}(): string
    {{
        return view('{template}', ['page' => '{page}']);
    }}""")
        s=read(src/f'app/Views/{old}/{page}.php')
        lang=re.search('<html lang="(.*?)"',s)[1]
        head=re.search(r'<head>(.*?)</head>',s,re.S)[1].strip()
        head=re.sub(r'<base [^>]*>','',head)
        body=s.split('<body>',1)[1].rsplit('</body>',1)[0].strip()
        if admin:
            assert '<div class="content">' in body
            body=body[body.index('<div class="content">')+len('<div class="content">'):]
            body=body.replace("<?php echo view('logout'); ?>",'')
            body='<div class="content">\n<?= $this->include(\'backend/layouts/header\') ?>\n'+body
        else:
            if page=='index':
                top=s.split('<header>',1)[1].split('<div class="nav">',1)[0]
                write('app/Views/frontend/layouts/preferences.php',convert(top))
            body=re.sub('<header>.*?</header>','',body,count=1,flags=re.S)
            body=re.sub('<footer>.*?</footer>',"<?= $this->include('frontend/layouts/footer') ?>",body,count=1,flags=re.S)
        write('app/Views/'+template+'.php',f"""<?= $this->extend('{area}/layouts/main') ?>
<?= $this->section('head') ?>
{convert(head)}
<?= $this->endSection() ?>

<?= $this->section('content') ?>
{convert(body.strip())}
<?= $this->endSection() ?>""")
    for mod,methods in controllers.items():
        write(f'app/Controllers/{area.capitalize()}/{mod}.php',"<?php\n\nnamespace App\\Controllers\\"+area.capitalize()+";\n\nuse App\\Controllers\\BaseController;\n\nclass "+mod+" extends BaseController\n{\n"+'\n\n'.join(methods)+"\n}")
    routes+="});\n"
    config+="    ];\n\n"
write('app/Config/SitePages.php',config+'}')
write('app/Config/Routes.php',routes+r"""
// Keep old bookmarks, including query parameters used by detail and edit forms.
foreach ([SitePages::FRONTEND, SitePages::BACKEND] as $group) {
    foreach ($group as $page => [$path]) {
        $prefix = str_starts_with($path, 'backend') ? 'backend/' : '';
        $routes->get($prefix . $page . '.html', static function () use ($path) {
            $query = service('request')->getUri()->getQuery();
            return redirect()->to(site_url($path) . ($query === '' ? '' : '?' . $query), 302);
        });
    }
}
$routes->get('frontend/index.html', static fn () => redirect()->to(site_url()));
""")

for area in ['frontend','backend']:
    admin=area=='backend'
    langs="['dashboard', 'manage-arts', 'website-settings']" if admin else "['privacy-pdpa']"
    write(f'app/Views/{area}/layouts/main.php',"""<!DOCTYPE html>
<html lang="<?= in_array($page, """+langs+""", true) ? 'th' : 'en' ?>" data-page="<?= esc($page) ?>" data-root="<?= base_url() ?>" data-mode="<?= !empty($staticExport) ? 'static' : 'ci4' ?>">
<head>
<?= $this->renderSection('head') ?>
</head>
<body>
<?= $this->include('"""+area+('/layouts/sidebar' if admin else '/layouts/header')+"""') ?>
<?= $this->renderSection('content') ?>
"""+("""<?php if (empty($staticExport)): ?>
<?= $this->include('backend/auth/logout') ?>
<?php endif ?>
""" if admin else '')+"""</body>
</html>""")
write('app/Views/frontend/layouts/header.php',"""<header>
    <?php if ($page === 'index'): ?>
        <?= $this->include('frontend/layouts/preferences') ?>
    <?php endif ?>
    <div class="nav">
        <a class="brand brand-logo-link" href="<?= site_url() ?>"><img class="site-logo" src="<?= base_url('assets/brand/mainlogo-web.png') ?>" alt="The Collected Space — Art and Way of Life"></a>
        <?= $this->include('frontend/layouts/navbar') ?>
        <div class="icons">
            <?php if ($page === 'demo-settings'): ?>
                <a href="<?= site_url() ?>" style="text-decoration:none"><span>FrontEnd</span></a>
            <?php else: ?>
                <a href="javascript:void(0)" onclick="toggleCart(true)" style="text-decoration:none"><span>Cart (<b id="cc">0</b>)</span></a>
            <?php endif ?>
        </div>
    </div>
</header>""")
write('app/Views/frontend/layouts/navbar.php',"""<?php
$links = ['index' => 'The Space', 'spaces' => 'Spaces', 'wine' => 'Wine', 'journal' => 'Journal',
    'artists' => 'Artists', 'events' => 'Events', 'shop' => 'Shop'];
$active = [
    'artist' => 'artists', 'wine-detail' => 'wine', 'journal-detail' => 'journal',
    'exhibition-detail' => 'events', 'book-event' => 'events', 'book-visit' => 'spaces',
    'register-interest' => 'spaces', 'sansai' => 'spaces', 'checkout' => 'shop', 'enquiry' => 'shop',
][$page] ?? $page;
if ($page === 'demo-settings') {
    unset($links['artists']);
}
?>
<nav>
    <?php foreach ($links as $slug => $label): ?>
        <a href="<?= site_url($slug === 'index' ? '' : $slug) ?>"<?= $active === $slug ? ' class="on" aria-current="page"' : '' ?>><?= esc($label) ?></a>
    <?php endforeach ?>
</nav>""")
footer=re.search('<footer>.*?</footer>',read(src/'app/Views/storefront/index.php'),re.S)[0]
footer=re.sub(r"""onclick="go\('([\w-]+)'\)\"""",r'href="\1.html"',footer)
footer=footer.replace('onclick="openSplashModal()"',"""onclick="<?= $page === 'index' ? 'openSplashModal()' : "toast('Connect to newsletter service')" ?>" """)
write('app/Views/frontend/layouts/footer.php',convert(footer))
a=read(src/'public/assets/admin/js/admin-main.js')
items=re.findall(r"\{ href: '([\w-]+).html', label: '(.*?)', match:",a)
assert len(items)==11,items
write('app/Views/backend/layouts/sidebar.php',"""<?php
$links = [
"""+''.join("    '"+name+"' => '"+label+"',\n" for name,label in items)+r"""];
$active = ['adminsetting' => 'dashboard', 'artist-form' => 'manage-artists', 'journal-form' => 'manage-journal'][$page] ?? $page;
?>
<div class="sidebar" id="admin-sidebar">
    <div class="admin-brand-block">
        <img class="admin-sidebar-logo" src="<?= base_url('assets/brand/mainlogo-light.png') ?>" alt="The Collected Space — Art and Way of Life">
        <div class="admin-brand-sub">BACK OFFICE</div>
    </div>
    <?php foreach ($links as $name => $label): ?>
        <a href="<?= site_url(\Config\SitePages::BACKEND[$name][0]) ?>"<?= $active === $name ? ' class="active" aria-current="page"' : '' ?>><?= esc($label) ?></a>
    <?php endforeach ?>
    <a href="<?= site_url() ?>" class="back-link">← View Public Website</a>
</div>""")
style=re.search(r"banner.style.cssText = '(.*?)';",a)[1]
write('app/Views/backend/layouts/header.php',f"""<div id="admin-demo-security-banner" style="{style}">
    <span><strong>Back Office Preview</strong> · Changes are stored in this browser only.</span>
    <a href="<?= site_url('backend/entry') ?>" style="color:#9C4A24;font-weight:600;text-decoration:underline;">Back Office Entry</a>
</div>""")
a=a[:a.index('    // 0. Unified')]+a[a.index('    // 1.',a.index('    // 0. Unified')):]
write('public/assets/admin/js/admin-main.js',a)
s=read(src/'public/assets/js/main.js')
s=s.replace("window.location.pathname.split('/').pop() || 'index.html'","document.documentElement.dataset.page")
s=s.replace("if (currentPage === routes[p])", "if (currentPage === (p === 'home' ? 'index' : p))")
s=re.sub(r"currentPage === '([\w-]+)\.html'",r"currentPage === '\1'",s)
s=s.replace("""document.querySelectorAll('a[href="wine.html"]').forEach(link => {""","""document.querySelectorAll('a[href]').forEach(link => {
    if (link.href !== galleryUrl('wine')) return;""")
s=s.replace('demoUrl: `${origin}/${rel}`','demoUrl: rel').replace('productionUrl: `${PUBLIC_BASE_URL}/${rel}`','productionUrl: new URL("journal-detail" + new URL(rel).search, PUBLIC_BASE_URL + "/").href')
lines=[]
for line in s.splitlines():
    if '.html' in line:
        if '//' in line.strip()[:2]:
            line=line.replace('.html','')
        elif 'href="' in line or 'onclick=' in line or 'window.location.href=' in line or chr(96) in line:
            line=re.sub(r'([\w-]+)\.html',lambda m:"$"+"{galleryUrl('"+m[1]+"')}",line)
            line=line.replace("'$"+"{galleryUrl('sansai')}'","galleryUrl('sansai')")
        else:
            line=re.sub(r"'([\w-]+)\.html([^']*)'",lambda m:"galleryUrl('"+m[1]+"')"+(" + '"+m[2]+"'" if m[2] else ''),line)
    lines.append(line)
s='\n'.join(lines)
s="""// Resolve public links from both storefront and nested Back Office pages.
function galleryUrl(page) {
  const { root, mode } = document.documentElement.dataset;
  const path = mode === 'static' ? page + '.html' : (page === 'index' ? '' : page);
  return new URL(path, new URL(root, document.baseURI)).href;
}

"""+s
write('public/assets/js/main.js',s)

