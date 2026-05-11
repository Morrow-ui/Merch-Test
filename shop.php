<?php
session_start();
$user = $_SESSION['user'] ?? null;
$initials = $user ? strtoupper(substr($user, 0, 2)) : 'GS';

$products = [
    // University
    ['img'=>'images\University-Shirt-Original.png.JPG','name'=>'University Shirt (Original Design)','category'=>'University','subcategory'=>'University','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A','#9E9E9E','#FFFFFF'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>''],
    ['img'=>'images\University-Shirt-Monicker.png.JPG','name'=>'University Shirt (Monicker Design)','category'=>'University','subcategory'=>'University','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A','#9E9E9E','#FFFFFF'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>''],
    ['img'=>'images\University-Jacket.png.JPG','name'=>'University Jacket','category'=>'University','subcategory'=>'University','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A','#9E9E9E','#4B5320','#C3B091','#1B2A4A'],'sizes'=>['M','L','XL','2XL'],'gender'=>''],

    // ID Lace - all institutes
    ['img'=>'images\CA-ID-LACE.png.JPG','name'=>'ID Lace — College of Agriculture','category'=>'ID Lace','subcategory'=>'College of Agriculture','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['One Size'],'gender'=>''],
    ['img'=>'images\CM-ID-LACE.png.JPG','name'=>'ID Lace — College of Management','category'=>'ID Lace','subcategory'=>'College of Management','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['One Size'],'gender'=>''],
    ['img'=>'images\CE-ID-LACE.png.JPG','name'=>'ID Lace — College of Education','category'=>'ID Lace','subcategory'=>'College of Education','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['One Size'],'gender'=>''],
    ['img'=>'images\CET-ID-LACE.png.JPG','name'=>'ID Lace — College of Engineering and Technology','category'=>'ID Lace','subcategory'=>'College of Engineering and Technology','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['One Size'],'gender'=>''],
    ['img'=>'images\IAS-ID-LACE.png.JPEG','name'=>'ID Lace — Institute of Arts and Sciences','category'=>'ID Lace','subcategory'=>'Institute of Arts and Sciences','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['One Size'],'gender'=>''],
    ['img'=>'images\IVM-ID-LACE.png.JPG','name'=>'ID Lace — Institute of Veterinary Medicine','category'=>'ID Lace','subcategory'=>'Institute of Veterinary Medicine','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['One Size'],'gender'=>''],
    ['img'=>'images\ICS-ID-LACE.png.JPG','name'=>'ID Lace — Institute of Computer Studies','category'=>'ID Lace','subcategory'=>'Institute of Computer Studies','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['One Size'],'gender'=>''],

    // College of Management
    ['img'=>'images\CE-Uniform-Male.png.JPEG','name'=>'College of Management Uniform — Male','category'=>'Uniform','subcategory'=>'College of Management','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Male'],
    ['img'=>'images\CE-Uniform-Female.png.JPEG','name'=>'College of Management Uniform — Female','category'=>'Uniform','subcategory'=>'College of Management','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Female'],
    ['img'=>'images\CM-Instishirt.png.jpg','name'=>'College of Management Instishirt — Male','category'=>'Insti Shirt','subcategory'=>'College of Management','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Male'],
    ['img'=>'images\CM-Instishirt.png.jpg','name'=>'College of Management Instishirt — Female','category'=>'Insti Shirt','subcategory'=>'College of Management','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Female'],

    // College of Agriculture
    ['img'=>'images\CA-Uniform-Male.png.JPEG','name'=>'College of Agriculture Uniform — Male','category'=>'Uniform','subcategory'=>'College of Agriculture','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Male'],
    ['img'=>'images\CA-Uniform-Female.png.JPEG','name'=>'College of Agriculture Uniform — Female','category'=>'Uniform','subcategory'=>'College of Agriculture','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Female'],
    ['img'=>'images\CA-Instishirt.png.jpg','name'=>'College of Agriculture Instishirt — Male','category'=>'Insti Shirt','subcategory'=>'College of Agriculture','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Male'],
    ['img'=>'images\CA-Instishirt.png.jpg','name'=>'College of Agriculture Instishirt — Female','category'=>'Insti Shirt','subcategory'=>'College of Agriculture','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Female'],

    // College of Engineering and Technology
    ['img'=>'images\CET-Uniform-Male.png.JPEG','name'=>'College of Engineering and Technology Uniform — Male','category'=>'Uniform','subcategory'=>'College of Engineering and Technology','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Male'],
    ['img'=>'images\CET-Uniform-Female.png.JPEG','name'=>'College of Engineering and Technology Uniform — Female','category'=>'Uniform','subcategory'=>'College of Engineering and Technology','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Female'],
    ['img'=>'images\CET-Instishirt.png.jpg','name'=>'College of Engineering and Technology Instishirt — Male','category'=>'Insti Shirt','subcategory'=>'College of Engineering and Technology','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Male'],
    ['img'=>'images\CET-Instishirt.png.jpg','name'=>'College of Engineering and Technology Instishirt — Female','category'=>'Insti Shirt','subcategory'=>'College of Engineering and Technology','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Female'],

    // College of Education
    ['img'=>'images\CE-Uniform-Male.png.JPEG','name'=>'College of Education Uniform — Male','category'=>'Uniform','subcategory'=>'College of Education','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Male'],
    ['img'=>'images\CE-Uniform-Female.png.JPEG','name'=>'College of Education Uniform — Female','category'=>'Uniform','subcategory'=>'College of Education','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Female'],
    ['img'=>'images\CE-Instishirt.png.jpg','name'=>'College of Education Instishirt — Male','category'=>'Insti Shirt','subcategory'=>'College of Education','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Male'],
    ['img'=>'images\CE-Instishirt.png.jpg','name'=>'College of Education Instishirt — Female','category'=>'Insti Shirt','subcategory'=>'College of Education','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Female'],

    // Institute of Arts and Sciences
    ['img'=>'images\IAS-Uniform-Male.png.JPEG','name'=>'Institute of Arts and Sciences Uniform — Male','category'=>'Uniform','subcategory'=>'Institute of Arts and Sciences','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Male'],
    ['img'=>'images\IAS-Uniform-Female.png.JPEG','name'=>'Institute of Arts and Sciences Uniform — Female','category'=>'Uniform','subcategory'=>'Institute of Arts and Sciences','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Female'],
    ['img'=>'images\IAS-Instishirt.png.png','name'=>'Institute of Arts and Sciences Instishirt — Male','category'=>'Insti Shirt','subcategory'=>'Institute of Arts and Sciences','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Male'],
    ['img'=>'images\IAS-Instishirt.png.png','name'=>'Institute of Arts and Sciences Instishirt — Female','category'=>'Insti Shirt','subcategory'=>'Institute of Arts and Sciences','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Female'],

    // Institute of Veterinary Medicine
    ['img'=>'images\IVM-Uniform-Male.png.JPEG','name'=>'Institute of Veterinary Medicine Uniform — Male','category'=>'Uniform','subcategory'=>'Institute of Veterinary Medicine','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Male'],
    ['img'=>'images\IVM-Uniform-Female.png.JPEG','name'=>'Institute of Veterinary Medicine Uniform — Female','category'=>'Uniform','subcategory'=>'Institute of Veterinary Medicine','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Female'],
    ['img'=>'images\IVM-Instishirt.png.png','name'=>'Institute of Veterinary Medicine Instishirt — Male','category'=>'Insti Shirt','subcategory'=>'Institute of Veterinary Medicine','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Male'],
    ['img'=>'images\IVM-Instishirt.png.png','name'=>'Institute of Veterinary Medicine Instishirt — Female','category'=>'Insti Shirt','subcategory'=>'Institute of Veterinary Medicine','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Female'],

    // Institute of Computer Studies
    ['img'=>'images\ICS-Uniform-Male.png.JPEG','name'=>'Institute of Computer Studies Uniform — Male','category'=>'Uniform','subcategory'=>'Institute of Computer Studies','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Male'],
    ['img'=>'images\ICS-Uniform-Female.png.JPEG','name'=>'Institute of Computer Studies Uniform — Female','category'=>'Uniform','subcategory'=>'Institute of Computer Studies','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Female'],
    ['img'=>'images\ICS-Instishirt.png.jpg','name'=>'Institute of Computer Studies Instishirt — Male','category'=>'Insti Shirt','subcategory'=>'Institute of Computer Studies','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Male'],
    ['img'=>'images\ICS-Instishirt.png.jpg','name'=>'Institute of Computer Studies Instishirt — Female','category'=>'Insti Shirt','subcategory'=>'Institute of Computer Studies','price'=>0,'original'=>null,'badge'=>null,'colors'=>['#1A1A1A'],'sizes'=>['S','M','L','XL','2XL'],'gender'=>'Female'],
];

$sizes = ['S','M','L','XL','2XL'];
$departments = ['University','College of Agriculture','College of Management','College of Education','College of Engineering and Technology','Institute of Arts and Sciences','Institute of Veterinary Medicine','Institute of Computer Studies'];
$bgColors = ['#F5EAEA','#EAF0F5','#EAF5EE','#F5F0EA','#EDEAF5','#F5EAF2','#EAF5F5','#F5F5EA'];
$cats = array_count_values(array_column($products, 'category'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>BASCMerch — Shop</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,800;1,700&family=Source+Sans+3:wght@300;400;500;600&family=Source+Serif+4:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
    --maroon:  #6B1A2A;
    --maroon2: #8B2535;
    --maroon3: #A93048;
    --maroon4: #C4556A;
    --gold:    #C9A227;
    --gold2:   #E9C46A;
    --gold3:   #F4D58D;
    --cream:   #FAF5ED;
    --parch:   #F2EAD8;
    --card:    #FDFAF5;
    --ink:     #1A0A0F;
    --muted:   #7A5560;
    --border:  #DDD0C8;
    --light:   #F8F0F2;
}

body { background: url('images\basc-logo.png.png') center/cover fixed no-repeat; font-family: 'Source Sans 3', sans-serif; color: var(--ink); min-height: 100vh; }

/* Diagonal stripe texture overlay */
body::before {
    background-image: ...; /* keep or remove */
    opacity: 0.4; /* lower this */
}

/* ── NAV ── */
nav {
    position: sticky; top: 0; z-index: 100;
    background: linear-gradient(135deg, #3D0A14 0%, var(--maroon) 50%, #4A1020 100%);
    border-bottom: 3px solid var(--gold);
    padding: 0 48px; height: 68px;
    display: flex; align-items: center; justify-content: space-between;
    box-shadow: 0 4px 24px rgba(107,26,42,0.4);
}
nav::after {
    content: '';
    position: absolute; bottom: -6px; left: 0; right: 0; height: 3px;
    background: linear-gradient(90deg, transparent, rgba(201,162,39,0.3), transparent);
}
.nav-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
.nav-seal { width: 46px; height: 46px; border-radius: 50%; border: 2px solid var(--gold); object-fit: cover; background: #fff; box-shadow: 0 0 0 3px rgba(201,162,39,0.2), 0 4px 12px rgba(0,0,0,0.3); }
.nav-seal-fallback { width: 46px; height: 46px; border-radius: 50%; background: rgba(201,162,39,0.2); border: 2px solid var(--gold); display: none; align-items: center; justify-content: center; }
.nav-name { font-family: 'Playfair Display', serif; font-size: 1.3rem; color: #fff; font-weight: 800; letter-spacing: 0.04em; }
.nav-name span { color: var(--gold2); }
.nav-links { display: flex; align-items: center; gap: 32px; list-style: none; }
.nav-links a { text-decoration: none; color: rgba(255,255,255,0.55); font-size: 0.86rem; font-weight: 500; transition: color 0.2s; letter-spacing: 0.04em; position: relative; }
.nav-links a::after { content:''; position:absolute; bottom:-4px; left:0; right:0; height:2px; background:var(--gold); transform:scaleX(0); transition:transform 0.2s; }
.nav-links a:hover, .nav-links a.active { color: var(--gold2); }
.nav-links a:hover::after, .nav-links a.active::after { transform: scaleX(1); }
.nav-right { display: flex; align-items: center; gap: 14px; }
.cart-btn { background: rgba(201,162,39,0.15); color: var(--gold2); border: 1.5px solid rgba(201,162,39,0.5); border-radius: 6px; padding: 9px 18px; font-family: 'Source Sans 3', sans-serif; font-size: 0.84rem; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: all 0.2s; }
.cart-btn:hover { background: var(--gold); color: var(--ink); border-color: var(--gold); }
.cart-count { background: var(--gold); color: var(--ink); border-radius: 99px; min-width: 20px; height: 20px; padding: 0 5px; font-size: 0.65rem; display: flex; align-items: center; justify-content: center; font-weight: 700; }
.user-avatar { width: 36px; height: 36px; background: rgba(201,162,39,0.2); border: 2px solid rgba(201,162,39,0.5); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--gold2); font-size: 0.78rem; font-weight: 700; }
.logout-link { font-size: 0.78rem; color: rgba(255,255,255,0.4); text-decoration: none; transition: color 0.2s; }
.logout-link:hover { color: var(--gold2); }

/* ── HERO ── */
.hero {
    margin: 28px 48px; border-radius: 16px;
    background:
        radial-gradient(ellipse at 70% 50%, rgba(201,162,39,0.12) 0%, transparent 55%),
        radial-gradient(ellipse at 20% 80%, rgba(107,26,42,0.6) 0%, transparent 50%),
        linear-gradient(135deg, #2D0610 0%, #6B1A2A 45%, #4A1020 100%);
    padding: 56px 64px;
    display: flex; align-items: center; justify-content: space-between;
    position: relative; overflow: hidden; z-index: 1;
    border: 1px solid rgba(201,162,39,0.25);
    box-shadow: 0 8px 40px rgba(107,26,42,0.3);
}
/* Hero decorative corner borders */
.hero::before {
    content: '';
    position: absolute; inset: 14px;
    border: 1px solid rgba(201,162,39,0.15);
    border-radius: 8px; pointer-events: none;
}
/* Hero subtle pattern */
.hero-pattern {
    position: absolute; inset: 0; pointer-events: none; opacity: 0.05;
    background-image: repeating-linear-gradient(0deg, rgba(201,162,39,1) 0px, rgba(201,162,39,1) 1px, transparent 1px, transparent 24px),
                      repeating-linear-gradient(90deg, rgba(201,162,39,1) 0px, rgba(201,162,39,1) 1px, transparent 1px, transparent 24px);
}
.hero-badge { display: inline-flex; align-items: center; gap: 8px; background: rgba(201,162,39,0.18); border: 1px solid rgba(201,162,39,0.45); color: var(--gold2); border-radius: 4px; padding: 5px 14px; font-size: 0.7rem; font-family: 'Source Serif 4', serif; font-style: italic; letter-spacing: 0.1em; margin-bottom: 20px; }
.hero-left { position: relative; z-index: 2; }
.hero h1 { font-family: 'Playfair Display', serif; font-size: clamp(2rem, 3.2vw, 3.2rem); color: #fff; line-height: 1.08; font-weight: 800; }
.hero h1 em { color: var(--gold2); font-style: normal; }
.hero p { color: rgba(255,255,255,0.45); font-size: 0.88rem; margin-top: 16px; max-width: 400px; line-height: 1.75; font-style: italic; font-family: 'Source Serif 4', serif; }
.hero-cta { margin-top: 28px; display: flex; gap: 12px; }
.btn-primary { background: linear-gradient(135deg, var(--gold) 0%, var(--gold2) 100%); color: var(--ink); border: none; padding: 12px 28px; border-radius: 6px; font-weight: 700; font-size: 0.87rem; cursor: pointer; font-family: 'Source Sans 3', sans-serif; transition: all 0.2s; box-shadow: 0 4px 14px rgba(201,162,39,0.35); }
.btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(201,162,39,0.45); }
.btn-secondary { background: transparent; color: rgba(255,255,255,0.65); border: 1.5px solid rgba(255,255,255,0.2); padding: 12px 28px; border-radius: 6px; font-weight: 500; font-size: 0.87rem; cursor: pointer; font-family: 'Source Sans 3', sans-serif; transition: all 0.2s; }
.btn-secondary:hover { border-color: rgba(255,255,255,0.5); color: #fff; }
.hero-right { position: relative; z-index: 2; text-align: right; display: flex; flex-direction: column; gap: 24px; }
.stat-block .num { font-family: 'Playfair Display', serif; font-size: 3rem; color: var(--gold2); line-height: 1; font-weight: 800; }
.stat-block .lbl { font-size: 0.65rem; color: rgba(255,255,255,0.35); letter-spacing: 0.18em; text-transform: uppercase; margin-top: 4px; font-family: 'Source Serif 4', serif; }

/* ── DIVIDER ── */
.section-divider { display: flex; align-items: center; gap: 16px; padding: 0 48px; margin: 12px 0; }
.section-divider::before, .section-divider::after { content:''; flex:1; height:1px; background: linear-gradient(to right, transparent, rgba(107,26,42,0.2), transparent); }
.section-divider span { font-family: 'Source Serif 4', serif; font-size: 0.68rem; color: var(--maroon3); letter-spacing: 0.2em; text-transform: uppercase; font-style: italic; }

/* ── MAIN LAYOUT ── */
.main { display: grid; grid-template-columns: 256px 1fr; gap: 28px; padding: 0 48px 60px; position: relative; z-index: 1; }

/* ── SIDEBAR ── */
.sidebar { padding-top: 4px; }
.sidebar-card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; margin-bottom: 16px; box-shadow: 0 2px 12px rgba(107,26,42,0.06); }
.sidebar-card-header { background: linear-gradient(135deg, var(--maroon) 0%, var(--maroon2) 100%); padding: 12px 18px; display: flex; align-items: center; gap: 8px; }
.sidebar-card-header span { font-family: 'Source Serif 4', serif; font-size: 0.65rem; letter-spacing: 0.18em; text-transform: uppercase; color: rgba(255,255,255,0.7); font-style: italic; }
.sidebar-card-header .dot { width: 6px; height: 6px; border-radius: 50%; background: var(--gold2); flex-shrink: 0; }
.sidebar-card-body { padding: 10px 8px; }
.filter-list { list-style: none; }
.filter-list li a { display: flex; align-items: center; justify-content: space-between; padding: 8px 12px; border-radius: 6px; text-decoration: none; color: var(--muted); font-size: 0.84rem; font-weight: 500; transition: all 0.15s; }
.filter-list li a:hover { background: rgba(107,26,42,0.06); color: var(--maroon); }
.filter-list li a.active { background: var(--maroon); color: #fff; }
.filter-count { font-size: 0.68rem; opacity: 0.55; font-style: italic; font-family: 'Source Serif 4', serif; }

/* Institute list special */
.inst-list { list-style: none; }
.inst-list li a { display: flex; align-items: center; gap: 8px; padding: 8px 12px; border-radius: 6px; text-decoration: none; color: var(--muted); font-size: 0.8rem; font-weight: 500; transition: all 0.15s; line-height: 1.35; }
.inst-list li a::before { content:''; width:8px; height:8px; border-radius:50%; background:var(--border); flex-shrink:0; transition: background 0.15s; }
.inst-list li a:hover { background: rgba(107,26,42,0.06); color: var(--maroon); }
.inst-list li a:hover::before { background: var(--maroon3); }
.inst-list li a.active { background: var(--maroon); color: #fff; }
.inst-list li a.active::before { background: var(--gold2); }

.size-grid { display: flex; flex-wrap: wrap; gap: 6px; padding: 4px 4px 8px; }
.size-box { padding: 6px 10px; border: 1.5px solid var(--border); border-radius: 5px; font-size: 0.72rem; font-weight: 600; cursor: pointer; color: var(--muted); transition: all 0.15s; }
.size-box:hover { border-color: var(--maroon2); color: var(--maroon); }
.size-box.active { background: var(--maroon); color: #fff; border-color: var(--maroon); }

.gender-btns { display: flex; gap: 6px; padding: 4px 4px 8px; }
.gender-btn { flex: 1; padding: 7px; border: 1.5px solid var(--border); border-radius: 5px; font-size: 0.78rem; font-weight: 600; cursor: pointer; color: var(--muted); background: transparent; transition: all 0.15s; font-family: 'Source Sans 3', sans-serif; }
.gender-btn:hover { border-color: var(--maroon2); color: var(--maroon); }
.gender-btn.active { background: var(--maroon); color: #fff; border-color: var(--maroon); }

/* ── PRODUCTS AREA ── */
.products-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 18px; padding-top: 4px; }
.products-title { font-family: 'Playfair Display', serif; font-size: 1.45rem; font-weight: 700; color: var(--maroon); }
.products-title span { font-family: 'Source Serif 4', serif; font-size: 0.9rem; color: var(--muted); font-weight: 400; font-style: italic; margin-left: 8px; }
.sort-select { background: var(--card); border: 1.5px solid var(--border); border-radius: 6px; padding: 8px 14px; font-family: 'Source Sans 3', sans-serif; font-size: 0.82rem; color: var(--ink); cursor: pointer; outline: none; transition: border-color 0.2s; }
.sort-select:focus { border-color: var(--maroon2); }

/* Category pills */
.category-pills { display: flex; gap: 8px; margin-bottom: 22px; flex-wrap: wrap; }
.pill { padding: 7px 16px; border-radius: 5px; border: 1.5px solid var(--border); background: var(--card); font-size: 0.8rem; font-weight: 600; cursor: pointer; transition: all 0.15s; color: var(--muted); font-family: 'Source Sans 3', sans-serif; }
.pill:hover { border-color: var(--maroon2); color: var(--maroon); background: rgba(107,26,42,0.04); }
.pill.active { background: var(--maroon); border-color: var(--maroon); color: #fff; }

/* ── PRODUCT GRID ── */
.product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 18px; }

.product-card-wrap { }
.product-card { background: var(--card); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; transition: transform 0.22s, box-shadow 0.22s; cursor: pointer; position: relative; }
.product-card:hover { transform: translateY(-5px); box-shadow: 0 14px 40px rgba(107,26,42,0.16); }

/* Card top ribbon accent */
.product-card::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; background:linear-gradient(90deg, var(--maroon), var(--maroon3), var(--gold)); opacity:0; transition:opacity 0.2s; z-index:2; }
.product-card:hover::before { opacity:1; }

.product-img { width:100%; aspect-ratio:1; display:flex; align-items:center; justify-content:center; position:relative; overflow:hidden; }
.product-img img { width:100%; height:100%; object-fit:cover; }
.product-img .no-img { width:100%; height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:8px; }
.product-img .no-img svg { width:38px; height:38px; opacity:0.25; }
.product-img .no-img span { font-size:0.66rem; color:var(--muted); opacity:0.6; font-style:italic; font-family:'Source Serif 4',serif; }

.product-badge { position:absolute; top:10px; left:10px; padding:3px 9px; border-radius:3px; font-size:0.62rem; font-weight:700; letter-spacing:0.08em; text-transform:uppercase; font-family:'Source Serif 4',serif; z-index:1; }
.badge-new  { background:var(--maroon); color:#fff; }
.badge-sale { background:var(--gold); color:var(--ink); }
.badge-popular { background:#3D1A5C; color:#fff; }

.wishlist-btn { position:absolute; top:10px; right:10px; width:30px; height:30px; background:rgba(255,255,255,0.92); border:none; border-radius:50%; display:flex; align-items:center; justify-content:center; cursor:pointer; font-size:0.9rem; transition:all 0.15s; z-index:1; }
.wishlist-btn:hover { transform:scale(1.12); background:#fff; }

.product-info { padding: 14px 16px; border-top: 1px solid var(--border); }
.product-category { font-size:0.62rem; letter-spacing:0.12em; text-transform:uppercase; color:var(--maroon3); margin-bottom:4px; font-style:italic; font-family:'Source Serif 4',serif; }
.product-name { font-weight:600; font-size:0.88rem; color:var(--ink); margin-bottom:8px; line-height:1.35; }
.product-variants { display:flex; gap:4px; margin-bottom:10px; }
.variant-dot { width:14px; height:14px; border-radius:50%; border:2px solid var(--border); cursor:pointer; flex-shrink:0; }
.product-footer { display:flex; align-items:center; justify-content:space-between; }
.product-price { font-size:0.94rem; font-weight:600; color:var(--maroon); font-family:'Source Serif 4',serif; }
.product-price .original { font-size:0.74rem; color:var(--muted); text-decoration:line-through; margin-right:5px; font-style:italic; }
.price-tba { font-size:0.74rem; color:var(--muted); font-style:italic; font-family:'Source Serif 4',serif; }
.add-btn { width:30px; height:30px; background:var(--maroon); color:#fff; border:none; border-radius:6px; font-size:1.1rem; cursor:pointer; display:flex; align-items:center; justify-content:center; transition:all 0.2s; }
.add-btn:hover { background:var(--gold); color:var(--ink); transform:scale(1.08); }

/* ── TOAST ── */
.toast { position:fixed; bottom:32px; right:32px; background:var(--maroon); color:#fff; padding:13px 20px; border-radius:8px; font-size:0.86rem; font-weight:500; transform:translateY(100px); opacity:0; transition:all 0.3s ease; z-index:999; border-left:3px solid var(--gold); box-shadow:0 8px 24px rgba(107,26,42,0.4); }
.toast.show { transform:translateY(0); opacity:1; }

/* ── CART DRAWER ── */
.cart-overlay { position:fixed; inset:0; background:rgba(61,10,20,0.55); z-index:200; opacity:0; pointer-events:none; transition:opacity 0.3s; }
.cart-overlay.open { opacity:1; pointer-events:all; }
.cart-drawer { position:fixed; top:0; right:0; width:390px; height:100vh; background:var(--card); z-index:201; transform:translateX(100%); transition:transform 0.35s cubic-bezier(0.4,0,0.2,1); display:flex; flex-direction:column; border-left:1px solid var(--border); }
.cart-drawer.open { transform:translateX(0); }
.cart-header { padding:22px 24px; border-bottom:2px solid var(--gold); display:flex; align-items:center; justify-content:space-between; background:linear-gradient(135deg, #3D0A14 0%, var(--maroon) 100%); }
.cart-header h3 { font-family:'Playfair Display',serif; font-size:1.2rem; color:#fff; font-weight:700; }
.cart-header p { font-size:0.72rem; color:rgba(255,255,255,0.45); font-style:italic; margin-top:2px; }
.close-btn { background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.2); font-size:1rem; cursor:pointer; color:rgba(255,255,255,0.7); width:30px; height:30px; border-radius:50%; display:flex; align-items:center; justify-content:center; transition:all 0.2s; }
.close-btn:hover { background:rgba(255,255,255,0.2); color:#fff; }
.cart-items { flex:1; overflow-y:auto; padding:16px 24px; }
.cart-item { display:flex; align-items:center; gap:12px; padding:13px 0; border-bottom:1px solid var(--border); }
.cart-item-img { width:52px; height:52px; background:var(--light); border-radius:7px; display:flex; align-items:center; justify-content:center; flex-shrink:0; border:1px solid var(--border); overflow:hidden; }
.cart-item-img img { width:100%; height:100%; object-fit:cover; }
.cart-item-img .no-img-sm { width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:var(--light); color:var(--muted); font-size:0.58rem; text-align:center; padding:4px; font-style:italic; }
.cart-item-info { flex:1; min-width:0; }
.cart-item-name { font-weight:600; font-size:0.83rem; margin-bottom:3px; line-height:1.3; }
.cart-item-price { font-size:0.76rem; color:var(--maroon2); font-style:italic; font-family:'Source Serif 4',serif; }
.cart-item-remove { background:none; border:none; color:var(--muted); cursor:pointer; font-size:0.9rem; transition:color 0.2s; padding:2px 4px; border-radius:3px; }
.cart-item-remove:hover { color:#C0392B; background:rgba(192,57,43,0.08); }
.cart-empty { text-align:center; padding:60px 20px; color:var(--muted); }
.cart-empty p { font-size:0.86rem; line-height:1.7; font-style:italic; font-family:'Source Serif 4',serif; }
.cart-footer { padding:20px 24px; border-top:1px solid var(--border); background:var(--light); }
.cart-total { display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; padding-bottom:14px; border-bottom:1px solid var(--border); }
.cart-total-label { font-weight:600; font-size:0.88rem; color:var(--muted); }
.cart-total-amount { font-family:'Playfair Display',serif; font-size:1.3rem; color:var(--maroon); font-weight:700; }
.btn-checkout { width:100%; padding:13px; background:linear-gradient(135deg, var(--maroon) 0%, var(--maroon2) 100%); color:#fff; border:none; border-radius:8px; font-family:'Playfair Display',serif; font-size:1rem; font-weight:700; letter-spacing:0.04em; cursor:pointer; transition:all 0.2s; box-shadow:0 4px 14px rgba(107,26,42,0.3); }
.btn-checkout:hover { opacity:0.9; transform:translateY(-1px); }

/* ── MODAL ── */
.modal-overlay { position:fixed; inset:0; background:rgba(61,10,20,0.65); z-index:300; opacity:0; pointer-events:none; transition:opacity 0.3s; }
.modal-overlay.open { opacity:1; pointer-events:all; }
.modal { position:fixed; top:50%; left:50%; transform:translate(-50%,-52%) scale(0.95); width:min(680px,92vw); background:var(--card); border-radius:16px; z-index:301; opacity:0; pointer-events:none; transition:all 0.3s cubic-bezier(0.34,1.56,0.64,1); border:1px solid var(--border); overflow:hidden; box-shadow:0 24px 64px rgba(61,10,20,0.4); }
.modal.open { opacity:1; pointer-events:all; transform:translate(-50%,-50%) scale(1); }
.modal-close { position:absolute; top:12px; right:12px; background:var(--light); border:1px solid var(--border); width:30px; height:30px; border-radius:50%; cursor:pointer; font-size:0.85rem; color:var(--muted); z-index:2; display:flex; align-items:center; justify-content:center; transition:all 0.2s; }
.modal-close:hover { background:var(--maroon); color:#fff; border-color:var(--maroon); }
.modal-body { display:grid; grid-template-columns:1fr 1fr; }
.modal-img { aspect-ratio:1; display:flex; align-items:center; justify-content:center; background:var(--light); overflow:hidden; }
.modal-img img { width:100%; height:100%; object-fit:cover; }
.modal-img .no-img-lg { width:100%; height:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:10px; color:var(--border); }
.modal-img .no-img-lg svg { width:52px; height:52px; opacity:0.3; }
.modal-img .no-img-lg span { font-size:0.72rem; color:var(--muted); font-style:italic; opacity:0.7; }
.modal-info { padding:28px 26px; display:flex; flex-direction:column; gap:12px; }
.modal-category { font-size:0.63rem; letter-spacing:0.13em; text-transform:uppercase; color:var(--maroon3); font-style:italic; font-family:'Source Serif 4',serif; }
.modal-name { font-family:'Playfair Display',serif; font-weight:700; font-size:1.1rem; color:var(--ink); line-height:1.3; }
.modal-price { font-size:1.1rem; font-weight:600; color:var(--maroon); font-family:'Source Serif 4',serif; }
.modal-lbl { font-size:0.62rem; letter-spacing:0.13em; text-transform:uppercase; color:var(--maroon3); font-style:italic; font-family:'Source Serif 4',serif; margin-top:2px; }
.modal-sizes { display:flex; flex-wrap:wrap; gap:6px; }
.modal-size-box { padding:5px 11px; border:1.5px solid var(--border); border-radius:5px; font-size:0.76rem; font-weight:600; cursor:pointer; color:var(--muted); transition:all 0.15s; }
.modal-size-box:hover { border-color:var(--maroon2); color:var(--maroon); }
.modal-size-box.active { background:var(--maroon); color:#fff; border-color:var(--maroon); }
.modal-colors { display:flex; gap:6px; align-items:center; }
.modal-color-dot { width:22px; height:22px; border-radius:50%; border:2px solid var(--border); cursor:pointer; transition:transform 0.15s; }
.modal-color-dot:hover { transform:scale(1.18); }
.modal-color-dot.selected { box-shadow:0 0 0 3px var(--maroon); }
.modal-qty-row { display:flex; align-items:center; justify-content:space-between; }
.qty-ctrl { display:flex; align-items:center; }
.qty-ctrl button { width:30px; height:30px; background:var(--light); border:1.5px solid var(--border); cursor:pointer; font-size:1rem; color:var(--ink); transition:all 0.15s; }
.qty-ctrl button:first-child { border-radius:6px 0 0 6px; }
.qty-ctrl button:last-child { border-radius:0 6px 6px 0; }
.qty-ctrl button:hover { background:var(--maroon); color:#fff; border-color:var(--maroon); }
.qty-ctrl span { width:38px; height:30px; border:1.5px solid var(--border); border-left:none; border-right:none; display:flex; align-items:center; justify-content:center; font-size:0.9rem; font-style:italic; }
.modal-add-btn { margin-top:auto; padding:13px; background:linear-gradient(135deg, var(--maroon) 0%, var(--maroon2) 100%); color:#fff; border:none; border-radius:8px; font-family:'Playfair Display',serif; font-size:1rem; font-weight:700; cursor:pointer; transition:all 0.2s; box-shadow:0 4px 14px rgba(107,26,42,0.3); }
.modal-add-btn:hover { opacity:0.9; transform:translateY(-1px); }
</style>
</head>
<body>

<!-- NAV -->
<nav>
    <a href="index.php" class="nav-brand">
        <img src="images\basc-logo.png.png" alt="BASC" class="nav-seal"
             onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
        <div class="nav-seal-fallback">B</div>
        <div class="nav-name">BASC<span>Merch</span></div>
    </a>
    <ul class="nav-links">
        <li><a href="#" class="active">Shop</a></li>
        <li><a href="#">New Arrivals</a></li>
        <li><a href="admin_login.php">Admin</a></li>
    </ul>
    <div class="nav-right">
        <button class="cart-btn" onclick="openCart()">
            Pre-order List <span class="cart-count" id="cartCount">0</span>
        </button>
        <div class="user-avatar"><?= $initials ?></div>
        <?php if ($user): ?>
            <a href="logout.php" class="logout-link">Logout</a>
        <?php endif; ?>
    </div>
</nav>

<!-- HERO -->
<div class="hero">
    <div class="hero-pattern"></div>
    <div class="hero-left">
        <div class="hero-badge">✦ Official BASC Merchandise 2025</div>
        <h1>Pre-order Your<br>Official <em>BASC</em><br>Gear Today.</h1>
        <p>Rep your institute with pride — uniforms, insti shirts, university wear & more. All items are made-to-order for Bulacan Agricultural State College.</p>
        <div class="hero-cta">
            <button class="btn-primary" onclick="document.querySelector('.main').scrollIntoView({behavior:'smooth'})">Browse Items</button>
            <button class="btn-secondary" onclick="openCart()">View Pre-order List</button>
        </div>
    </div>
    <div class="hero-right">
        <div class="stat-block"><div class="num"><?= count($products) ?>+</div><div class="lbl">Products</div></div>
        <div class="stat-block"><div class="num">7</div><div class="lbl">Institutes</div></div>
        <div class="stat-block"><div class="num">100%</div><div class="lbl">Official</div></div>
    </div>
</div>

<div class="section-divider"><span>Browse the Collection</span></div>

<!-- MAIN -->
<div class="main">
    <!-- SIDEBAR -->
    <aside class="sidebar">

        <!-- Categories -->
        <div class="sidebar-card">
            <div class="sidebar-card-header"><div class="dot"></div><span>Categories</span></div>
            <div class="sidebar-card-body">
                <ul class="filter-list">
                    <li><a href="#" class="active" onclick="event.preventDefault(); filterSidebar(this,'All')">All Items <span class="filter-count"><?= count($products) ?></span></a></li>
                    <?php foreach ($cats as $cat => $count): ?>
                    <li><a href="#" onclick="event.preventDefault(); filterSidebar(this,'<?= addslashes($cat) ?>')"><?= $cat ?> <span class="filter-count"><?= $count ?></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Institute / College -->
        <div class="sidebar-card">
            <div class="sidebar-card-header"><div class="dot"></div><span>Institute / College</span></div>
            <div class="sidebar-card-body">
                <ul class="inst-list">
                    <li><a href="#" class="active" onclick="event.preventDefault(); filterInstitute(this,'All')">All Institutes</a></li>
                    <?php foreach ($departments as $d): ?>
                    <li><a href="#" onclick="event.preventDefault(); filterInstitute(this,'<?= addslashes($d) ?>')"><?= $d ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Gender -->
        <div class="sidebar-card">
            <div class="sidebar-card-header"><div class="dot"></div><span>Gender</span></div>
            <div class="sidebar-card-body">
                <div class="gender-btns">
                    <button class="gender-btn active" onclick="filterGender(this,'All')">All</button>
                    <button class="gender-btn" onclick="filterGender(this,'Male')">Male</button>
                    <button class="gender-btn" onclick="filterGender(this,'Female')">Female</button>
                </div>
            </div>
        </div>

        <!-- Size -->
        <div class="sidebar-card">
            <div class="sidebar-card-header"><div class="dot"></div><span>Size</span></div>
            <div class="sidebar-card-body">
                <div class="size-grid">
                    <?php foreach ($sizes as $s): ?>
                    <div class="size-box" onclick="toggleSize(this)"><?= $s ?></div>
                    <?php endforeach; ?>
                    <div class="size-box" onclick="toggleSize(this)">One Size</div>
                </div>
            </div>
        </div>

    </aside>

    <!-- PRODUCTS -->
    <div>
        <div class="products-header">
            <div class="products-title">All Products <span id="visibleCount"><?= count($products) ?> items</span></div>
            <select class="sort-select" onchange="setSort(this.value)">
                <option value="featured">Sort: Featured</option>
                <option value="name-asc">Name: A — Z</option>
                <option value="name-desc">Name: Z — A</option>
            </select>
        </div>

        <div class="category-pills">
            <span class="pill active" onclick="filterPill(this)">All</span>
            <?php foreach (array_keys($cats) as $cat): ?>
            <span class="pill" onclick="filterPill(this)"><?= $cat ?></span>
            <?php endforeach; ?>
        </div>

        <div class="product-grid" id="productGrid">
            <?php foreach ($products as $i => $p):
                $bg = $bgColors[$i % count($bgColors)];
                $badgeClass = $p['badge'] === 'new' ? 'badge-new' : ($p['badge'] === 'sale' ? 'badge-sale' : 'badge-popular');
                $genderAttr = $p['gender'] ?: 'All';
                $instAttr = $p['subcategory'] ?: 'All';
            ?>
            <div class="product-card-wrap"
                 data-category="<?= htmlspecialchars($p['category']) ?>"
                 data-price="<?= $p['price'] ?>"
                 data-badge="<?= $p['badge'] ?>"
                 data-gender="<?= $genderAttr ?>"
                 data-institute="<?= htmlspecialchars($instAttr) ?>">
                <div class="product-card" onclick="openModal(<?= $i ?>)">
                    <div class="product-img" style="background:<?= $bg ?>;">
                        <?php if ($p['badge']): ?>
                        <span class="product-badge <?= $badgeClass ?>"><?= strtoupper($p['badge']) ?></span>
                        <?php endif; ?>
                        <button class="wishlist-btn" onclick="event.stopPropagation(); toggleWishlist(this)">♡</button>
                        <?php if (!empty($p['img'])): ?>
                            <img src="<?= htmlspecialchars($p['img']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" style="width:100%;height:100%;object-fit:cover;display:block;">
                        <?php else: ?>
                            <div class="no-img">
                                <span style="font-size:3.2rem;line-height:1;"><?= $p['emoji'] ?? '👕' ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="product-info">
                        <div class="product-category"><?= htmlspecialchars($p['subcategory'] ?: $p['category']) ?></div>
                        <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
                        <div class="product-variants">
                            <?php foreach ($p['colors'] as $c): ?>
                            <div class="variant-dot" style="background:<?= $c ?>;border-color:<?= ($c==='#FFFFFF'||$c==='#fff') ? '#ccc' : $c ?>;"></div>
                            <?php endforeach; ?>
                        </div>
                        <div class="product-footer">
                            <div class="product-price">
                                <?php if ($p['price'] > 0): ?>
                                    <?php if ($p['original']): ?><span class="original">₱<?= number_format($p['original']) ?></span><?php endif; ?>
                                    ₱<?= number_format($p['price']) ?>
                                <?php else: ?>
                                    <span class="price-tba">Price to be announced</span>
                                <?php endif; ?>
                            </div>
                            <button class="add-btn" onclick="event.stopPropagation(); openModal(<?= $i ?>)" title="Pre-order">+</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div><!-- /productGrid -->
    </div>
</div><!-- /main -->

<!-- PRE-ORDER DRAWER -->
<div class="cart-overlay" id="cartOverlay" onclick="closeCart()"></div>
<div class="cart-drawer" id="cartDrawer">
    <div class="cart-header">
        <div>
            <h3>Pre-order List</h3>
            <p>Items reserved for your pre-order</p>
        </div>
        <button class="close-btn" onclick="closeCart()">✕</button>
    </div>
    <div class="cart-items" id="cartItems">
        <div class="cart-empty"><p>Your pre-order list is empty.<br>Browse items and click + to add.</p></div>
    </div>
    <div class="cart-footer">
        <div class="cart-total">
            <span class="cart-total-label">Total Items</span>
            <span class="cart-total-amount" id="cartTotal">0 items</span>
        </div>
        <button class="btn-checkout">Proceed to Pre-order →</button>
    </div>
</div>

<div class="toast" id="toast">Added to pre-order!</div>

<!-- MODAL -->
<div class="modal-overlay" id="modalOverlay" onclick="closeModal()"></div>
<div class="modal" id="productModal">
    <button class="modal-close" onclick="closeModal()">✕</button>
    <div class="modal-body">
        <div class="modal-img" id="modalImg"></div>
        <div class="modal-info">
            <div class="modal-category" id="modalCategory"></div>
            <h2 class="modal-name" id="modalName"></h2>
            <div class="modal-price" id="modalPrice"></div>
            <div class="modal-lbl">Select Size</div>
            <div class="modal-sizes" id="modalSizes"></div>
            <div class="modal-lbl">Color Options</div>
            <div class="modal-colors" id="modalColors"></div>
            <div class="modal-qty-row">
                <div class="modal-lbl" style="margin:0">Quantity</div>
                <div class="qty-ctrl">
                    <button onclick="changeQty(-1)">−</button>
                    <span id="modalQty">1</span>
                    <button onclick="changeQty(1)">+</button>
                </div>
            </div>
            <button class="modal-add-btn" id="modalAddBtn">Pre-order This Item</button>
        </div>
    </div>
</div>

<script>
let cart = [];
let modalProduct = null;
let modalQtyVal = 1;
const productData = <?php echo json_encode(array_values($products)); ?>;
const bgColorsList = <?php echo json_encode($bgColors); ?>;

// ── CART ──────────────────────────────────────────────────
async function syncCart() {
    try {
        const res = await fetch('cart.php?json=1');
        const data = await res.json();
        cart = data.cart;
        renderCart(data.count, data.total);
    } catch(e) {}
}

async function serverCartAction(params) {
    const body = new URLSearchParams(params);
    const res = await fetch('cart.php', { method: 'POST', body });
    const data = await res.json();
    cart = data.cart;
    renderCart(data.count, data.total);
    return data;
}

function renderCart(count, total) {
    document.getElementById('cartCount').textContent = count;
    document.getElementById('cartTotal').textContent = count + ' item' + (count !== 1 ? 's' : '');
    const el = document.getElementById('cartItems');
    if (!cart.length) {
        el.innerHTML = '<div class="cart-empty"><p>Your pre-order list is empty.<br>Browse items and click + to add.</p></div>';
        return;
    }
    el.innerHTML = cart.map(item => `
        <div class="cart-item">
            <div class="cart-item-img" style="font-size:1.8rem;display:flex;align-items:center;justify-content:center;">
                ${item.emoji || '👕'}
            </div>
            <div class="cart-item-info">
                <div class="cart-item-name">${item.name}</div>
                <div class="cart-item-price">Size: ${item.size} · Qty: ${item.qty}${item.price > 0 ? ' · ₱' + Number(item.price * item.qty).toLocaleString() : ''}</div>
            </div>
            <div style="display:flex;align-items:center;gap:4px;">
                <button class="cart-item-remove" onclick="updateQty('${item.key}', ${item.qty - 1})" title="Remove one">−</button>
                <button class="cart-item-remove" onclick="updateQty('${item.key}', ${item.qty + 1})" title="Add one">+</button>
                <button class="cart-item-remove" onclick="removeItem('${item.key}')" title="Remove">✕</button>
            </div>
        </div>`).join('');
}

async function addToCart(name, price, emoji, size, category) {
    await serverCartAction({ action:'add', name, price, emoji: emoji||'👕', size, category: category||'' });
    showToast('Pre-ordered: ' + name.substring(0, 30) + (name.length > 30 ? '…' : ''));
    closeModal();
}

async function removeItem(key) { await serverCartAction({ action:'remove', key }); }
async function updateQty(key, qty) {
    if (qty < 1) { await serverCartAction({ action:'remove', key }); return; }
    await serverCartAction({ action:'update', key, qty });
}

function openCart()  { document.getElementById('cartDrawer').classList.add('open');  document.getElementById('cartOverlay').classList.add('open'); }
function closeCart() { document.getElementById('cartDrawer').classList.remove('open'); document.getElementById('cartOverlay').classList.remove('open'); }

function showToast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2500);
}

// ── MODAL ─────────────────────────────────────────────────
function openModal(idx) {
    const p = productData[idx];
    modalProduct = p; modalQtyVal = 1;
    const imgEl = document.getElementById('modalImg');
    imgEl.style.background = bgColorsList[idx % bgColorsList.length];
    imgEl.style.display = 'flex';
    imgEl.style.alignItems = 'center';
    imgEl.style.justifyContent = 'center';
    if (p.img) {
        imgEl.style.fontSize = '';
        imgEl.innerHTML = `<img src="${p.img}" alt="${p.name}" style="width:100%;height:100%;object-fit:cover;">`;
    } else {
        imgEl.style.fontSize = '6rem';
        imgEl.innerHTML = `<span>${p.emoji || '👕'}</span>`;
    }
    document.getElementById('modalCategory').textContent = p.subcategory || p.category;
    document.getElementById('modalName').textContent = p.name;
    document.getElementById('modalPrice').textContent = p.price > 0
        ? (p.original ? '₱' + p.original.toLocaleString() + '  ' : '') + '₱' + p.price.toLocaleString()
        : 'Price to be announced';
    document.getElementById('modalQty').textContent = 1;
    document.getElementById('modalSizes').innerHTML = p.sizes.map(s =>
        `<div class="modal-size-box" onclick="selectSize(this)">${s}</div>`).join('');
    const colorNames = {'#1A1A1A':'Black','#9E9E9E':'Gray','#FFFFFF':'White','#fff':'White','#4B5320':'Army Green','#C3B091':'Khaki','#1B2A4A':'Navy Blue'};
    document.getElementById('modalColors').innerHTML = p.colors.map(c =>
        `<div class="modal-color-dot" style="background:${c};border-color:${c==='#FFFFFF'||c==='#fff'?'#ccc':c}" title="${colorNames[c]||c}" onclick="selectColor(this)"></div>`).join('');
    document.getElementById('modalAddBtn').onclick = () => {
        const size = document.querySelector('.modal-size-box.active')?.textContent;
        if (!size) { showToast('Please select a size first.'); return; }
        for (let i = 0; i < modalQtyVal; i++) addToCart(p.name, p.price, p.emoji||'👕', size, p.category);
    };
    document.getElementById('modalOverlay').classList.add('open');
    document.getElementById('productModal').classList.add('open');
}

function closeModal() {
    document.getElementById('modalOverlay').classList.remove('open');
    document.getElementById('productModal').classList.remove('open');
}

function selectSize(el) { document.querySelectorAll('.modal-size-box').forEach(b => b.classList.remove('active')); el.classList.add('active'); }
function selectColor(el) { document.querySelectorAll('.modal-color-dot').forEach(b => b.classList.remove('selected')); el.classList.add('selected'); }
function changeQty(d) { modalQtyVal = Math.max(1, modalQtyVal + d); document.getElementById('modalQty').textContent = modalQtyVal; }

// ── FILTERS ───────────────────────────────────────────────
let activeCategory = 'All';
let activeGender   = 'All';
let activeInstitute = 'All';
let sortMode = 'featured';

function filterPill(el) {
    document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
    el.classList.add('active');
    activeCategory = el.textContent.trim();
    // sync sidebar category
    document.querySelectorAll('.filter-list a').forEach(a => {
        a.classList.toggle('active', a.textContent.trim().replace(/\s+\d+$/, '') === activeCategory || (activeCategory === 'All' && a.textContent.includes('All Items')));
    });
    applyFilters();
}

function filterSidebar(el, cat) {
    el.closest('ul').querySelectorAll('a').forEach(a => a.classList.remove('active'));
    el.classList.add('active');
    activeCategory = cat;
    document.querySelectorAll('.pill').forEach(p => { p.classList.toggle('active', p.textContent.trim() === cat || (cat === 'All' && p.textContent.trim() === 'All')); });
    applyFilters();
}

function filterGender(el, gender) {
    document.querySelectorAll('.gender-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    activeGender = gender;
    applyFilters();
}

function filterInstitute(el, inst) {
    el.closest('ul').querySelectorAll('a').forEach(a => a.classList.remove('active'));
    el.classList.add('active');
    activeInstitute = inst;
    applyFilters();
}

function toggleSize(el) { el.classList.toggle('active'); applyFilters(); }
function setSort(val) { sortMode = val; applyFilters(); }

function applyFilters() {
    const cards = document.querySelectorAll('.product-card-wrap');
    let visible = 0;
    cards.forEach(card => {
        const cat   = card.dataset.category;
        const gen   = card.dataset.gender;
        const inst  = card.dataset.institute;
        const catMatch  = activeCategory === 'All' || cat === activeCategory;
        const genMatch  = activeGender === 'All' || gen === activeGender || gen === 'All';
        const instMatch = activeInstitute === 'All' || inst === activeInstitute;
        const show = catMatch && genMatch && instMatch;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    // Sort visible items
    const grid = document.getElementById('productGrid');
    const items = [...grid.querySelectorAll('.product-card-wrap')].filter(c => c.style.display !== 'none');
    items.sort((a, b) => {
        const na = a.querySelector('.product-name')?.textContent || '';
        const nb = b.querySelector('.product-name')?.textContent || '';
        if (sortMode === 'name-asc')  return na.localeCompare(nb);
        if (sortMode === 'name-desc') return nb.localeCompare(na);
        return 0;
    });
    items.forEach(i => grid.appendChild(i));
    document.getElementById('visibleCount').textContent = visible + ' item' + (visible !== 1 ? 's' : '');
}

function toggleWishlist(btn) {
    const on = btn.textContent === '♥';
    btn.textContent = on ? '♡' : '♥';
    btn.style.color = on ? '' : 'var(--maroon)';
}

document.querySelector('.btn-checkout').addEventListener('click', () => {
    if (!cart.length) { showToast('Your pre-order list is empty!'); return; }
    window.location.href = 'checkout.php';
});

syncCart();
</script>
</body>
</html>
