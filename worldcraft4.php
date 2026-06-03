<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>

<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
<title>WorldCraft Online</title>
<style type="text/css">
.tst
{
overflow: auto;
}
.tab
{
cursor: pointer;
font-size:14px;
padding-left:8px;
padding-right:7px;
padding-top:4px;
margin-left:2px;
}

#propmap img{
vertical-align:-3px;
}

a:visited { font-weight:bold;text-decoration:none;}
a:hover { font-weight:bold;  text-decoration:none;}
a:active { font-weight:bold; text-decoration:underline;}
a:focus { font-weight:bold;  text-decoration:underline;}

.cur img{cursor: pointer;}
.cm
{
position:absolute;
opacity:0.3;
text-align: center;
cursor: pointer;
}

.cm2:hover{opacity:1;}

.tab2{ height:100%;overflow:auto;width:498px;}

.textpack_div{
color:#AAA;
float:left;
font-size:10px;
text-align:center;
margin-right:8px;
margin-top:2px;
}

.textpack_div img{cursor:pointer;}
.selmur{
position:absolute;
margin-top:-3px;
cursor:s-resize;
}
.spannoaff{display:none;}

body{
font-family:'Segoe Regular',Segoe,'Segoe UI',Arial,sans-serif;
font-size:12px;
}

#posa div{
display:inline;
margin-right:4px;
padding:2px;
padding-left:6px;
padding-right:6px;
background-color:#000;
border-radius:5px;
color:#FFF;
cursor:pointer;
opacity:.7;
-ms-filter: "alpha(opacity=70)"; 
alpha(opacity=10)
border:1px solid white;
border:1px solid #FFF;
}

#posa div:hover{
background-color:#333;
border:1px solid #AAA;
color:#FFF;
opacity:1;
-ms-filter: "alpha(opacity=100)";
}

.menusaveload{
background-color:#444;
position:absolute;
display:none;
color:#DDD;
z-index:3;
padding:4px
}

.menuclick{
cursor:pointer;
color:#FFF;
padding:2px;
}

.cachearmetable{
width:100%;
font-size:11px;
border:0px;
padding:0px;
border-collapse:collapse;

}
.cachearmetable tr td{
border:0px;
padding:0px;
}

.skyimg{
width:96px;
height:96px;
cursor:pointer;
margin-bottom:4px;
}

.mapimg{
width:140px;
height:140px;
cursor:pointer;
margin-bottom:4px;
}

.tabletmap tr td{
vertical-align:middle;
}

</style>

<script type="text/javascript" src="glMatrix-0.9.5.min.js"></script>
<script type="text/javascript" src="canvas3D.js"></script>

<script language="JavaScript" type="text/javascript">

var ie=document.all;
var n=dg&&!document.all;
var isdrag=false;var x,y;var dobj;
var plusang;
var afav;
var sebup,maxnbcar; // si mon pc est up ou non
var minmur=0,maxmur=128;
var debut,clic=0;
var lastgoodname='';
var selectcanvas3D=0;
document.onmousemove=movemouse;

var linktextperso_o='compil/sign/176-195-252-7.png?=';
var linktextperso=linktextperso_o+Math.floor(Math.random()*5000);


function up_txt_perso()
{
	
linktextperso=linktextperso_o+Math.floor(Math.random()*5000);

dg('latext2').src=linktextperso;


// on "touch" toute les bloc perso
var obj=dg('mess').value.split('\n')
for(var i=0;i<obj.length;i++)
	{
	if(obj[i].indexOf("perso1")!=-1)
		mess2_3D_obj(obj[i])
	}
}

function movemouse(e)
{
	var reaffiche=0;

	mousex = n ? e.clientX  : event.clientX;
	mousey = n ? e.clientY  : event.clientY;
	posy = n? window.pageYOffset : document.body.scrollTop;

if(selectcanvas3D)
	{
	canvas_handleMouseMove(e)
	return
	}
	
  if (isdrag)
  {
 	var X = tx - x;
 	var Y = ty - y;

	txxx = parseInt((mousex + X)/8)*8;
	tyyy = parseInt((mousey + Y)/8)*8;


	
	if(dobj.className=="selmur"){
	if(tyyy<0)tyyy=0;
	else if(dobj.id.substring(3,4)=='r'){if(tyyy>144){tyyy=144;}}
	else if(tyyy>128)tyyy=128;
	
	if(dobj.id=="sel1")
	{
	if(parseInt(dg("sel2").style.top)>=tyyy)return false;
	minmur=128-tyyy;
	}
	else if(dobj.id=="sel2") // sel2
	{
	if(parseInt(dg("sel1").style.top)<=tyyy)return false;
	maxmur=128-tyyy;
	}
	else if(dobj.id=="selr1")
	{
	if(parseInt(dg("selr2").style.top)>=tyyy)return false;
	MAJtoihigh('max',144-tyyy)
	}
	else if(dobj.id=="selr2") // sel2
	{
	if(parseInt(dg("selr1").style.top)<=tyyy)return false;
	MAJtoihigh('min',144-tyyy)
	}
	dobj.style.top=tyyy+"px";

	
	return false;
	}
	else if(dobj.id=="tt"){
	dobj.style.left = txxx;
	dobj.style.top = tyyy;
	if (dobj.style.zIndex=="13")
	{
	d2=dg('dta');
	d2.style.left=txxx;
	d2.style.top=tyyy+12;
	}
	return false;
	}
	
	else{
	dw=parseInt(dobj.style.width);
	dl=parseInt(dobj.style.left);
	dt=parseInt(dobj.style.top);
	dh=parseInt(dobj.style.height);	

	
if(dobj.id=="mv")
{
m=0;
xm=1288-parseInt(dobj.offsetParent.style.left);
ym=568-parseInt(dobj.offsetParent.style.top);
}
else if(dobj.id=="mvtst")
{
m=64;
xm=2000;
ym=2000;
}
else if(dobj.id=="mvtst3D")
{
m=64;
xm=2560;
ym=1600;
}
else if(dobj.id=="mvrot")
{
m=-200;
xm=200;
ym=200;
}
else
{
m=16;
xm=2600-dw;
ym=576-dh;
}

if (txxx<m)txxx=m;
if (tyyy<m)tyyy=m;
if (txxx>xm)txxx=xm;
if (tyyy>ym)tyyy=ym;


	if(dobj.id=="mv")
		{
		reaffiche=1;
		dobj.style.left = txxx;
		dobj.style.top = tyyy;
		dobj.offsetParent.style.width=dl+8+"px";
		dobj.offsetParent.style.height=dt+8+"px";
		
		dg("divinfosizex").style.display='block';
		dg("divinfosizex").style.left=parseInt(dobj.offsetParent.style.left)+dl/2+'px';
		dg("divinfosizex").style.top=parseInt(dobj.offsetParent.style.top)-20+'px';
		dg("divinfosizex").innerHTML=(dl+8)*2;
		
		dg("divinfosizey").style.display='block';
		dg("divinfosizey").style.left=parseInt(dobj.offsetParent.style.left)+dl+10+'px';
		dg("divinfosizey").style.top=parseInt(dobj.offsetParent.style.top)+dt/2+'px';
		dg("divinfosizey").innerHTML=(dt+8)*2;

		if(dobj.offsetParent.title.split(",")[1].substring(0,3)=="toi")MAJtoi(dobj.offsetParent);
		}
	else if(dobj.id=="mvrot")
	{
	dobj.style.left = txxx;
	dobj.style.top = tyyy;
	  
	myt=dobj.offsetParent.title.split(".");
 	fang=retalp(dobj,txxx,tyyy);
	af=parseInt(fang/5)*5+parseInt(myt[4])
	if(!(af==afav))
	{
	plusang=af;
	if(af>=360)af-=360;
	if(!(0<=af&&af<=360))return;
	MAJangle(dobj,myt[1],af);
	afav=af;
	}
	}
	else if(dobj.id=="mvtst"){
	d2=dg("tst");
	dobj.style.left = txxx;
	dobj.style.top = tyyy;	  
	d2.style.width= txxx+16-dg("canvas3D").offsetWidth;
	d2.style.height= tyyy-8;
	}
	else if(dobj.id=="mvtst3D"){
	d2=dg("canvas3D");
	dobj.style.left = txxx;
	dobj.style.top = tyyy;
	d2.width= txxx+16;
	d2.height= tyyy-8;
	tst=dg("tst");
	tst.style.left= txxx+16;
	dg("mvtst").style.left = dg("tst").offsetWidth+txxx;

	// changement du FOV
	
	gl.viewportWidth = dg("canvas3D").clientWidth;
    gl.viewportHeight = dg("canvas3D").clientHeight;
	refresh_3D_affich=1
	//EN ATTENTE
	}
	else{
	if(parseInt(dobj.style.left)!=txxx||parseInt(dobj.style.top) != tyyy) // optimisation : deplace seulement si different
		{
		reaffiche=1;
		dobj.style.left = txxx;
		dobj.style.top = tyyy;
		dg('prearm').style.display='none';
		}
}
if(reaffiche)change(dobj);
}
return false;
}
  
var d2 = n ? e.target : event.srcElement;
if (d2.title.split(",")[0]=="arm")document.onmousemove=mousemv;
}

function retalp(dobj,txxx,tyyy)
{
ar=0;
tx2=0;
ty2=0;
inv=1;
zx=dobj.offsetParent.offsetWidth/2;
zy=dobj.offsetParent.offsetHeight/2;
txxx-=zx;
tyyy-=zy;
if(txxx<0){ar=90;tx2=-txxx;}else tx2=txxx;
if(tyyy>=0){ar+=90;ty2=tyyy;}else ty2=-tyyy;
if(tyyy<0&&txxx<0){inv=-1;}
if(tyyy>0&&txxx>=0){ar+=180;inv=-1;}
if(tyyy<=0&&txxx>=0){ar=0;}
if(inv==-1){buf=tx2;tx2=ty2;ty2=buf;}
return Math.atan(ty2/tx2)*(180/Math.PI)+ar;
}

function MAJangle(dobj,lienimg,af)
{
var tx=dobj.offsetParent.offsetWidth;
var ty=dobj.offsetParent.offsetHeight;
var ctx = dobj.offsetParent.firstChild.getContext('2d');
ctx.save();
ctx.clearRect(0, 0, tx, ty);
ctx.translate(tx/2,ty/2)
ctx.rotate(-af * Math.PI / 180);
var img = new Image();
img.src = 'texture/obj/'+lienimg+'.png';
ctx.drawImage(img, -tx/2,-ty/2,tx, ty);
ctx.restore();
}

function deleteelem(dobj){
	var nomelemsup3D=dobj.id
	var ded=dg('mess');
	plce = ded.value.indexOf(dobj.id+",",0);

	plce2 =ded.value.indexOf("\n",plce);
	if(plce>-1)
	{
	var avi = ded.value.substring(plce,plce2+"\n");
	ded.value=ded.value.replace(avi,"");
	ded.value=ded.value.replace("\n\n","\n");
	ded.value=ded.value.replace("\n\n","\n");
	if(ded.value.charAt(0)=="\n"){ded.value=ded.value.replace("\n","");}
	}
	dobj.id="";
	mouseup();
	t=dg('tst');
	t.removeChild(dobj);
	
	mess2_3D_supp(nomelemsup3D)
	}
	
function selectmouse(e) 
{
clic++;
var fobj       = n ? e.target : event.srcElement;
var topelement = n ? "HTML" : "BODY";

  if (fobj.className == "cm") return false;
  if (fobj.className == "cm cm2") return false;

  ejs_context_close();
  
  
    if (fobj.id == "canvas3D")
	{
	selectcanvas3D=1;
	canvas_lastMouseX = e.clientX;
	canvas_lastMouseY = e.clientY;
	document.onmousemove=movemouse;
	return false;
	}
	
  while (fobj.tagName != topelement && fobj.className != "tra" && fobj.className != "selmur")
  {
    fobj = n ? fobj.parentNode : fobj.parentElement;
  }


  if (fobj.className=="tra"||fobj.className == "selmur")
  {
    isdrag = true;
    dobj = fobj;
    tx = parseInt(dobj.style.left);
    ty = parseInt(dobj.style.top);
    x = n ? e.clientX : event.clientX;
    y = n ? e.clientY : event.clientY;
	n ? dobj.style.opacity=.5 : dobj.style.filter="alpha(opacity=50)";
    
    document.onmousemove=movemouse;
    return false;
  }
}
function mouseup(e){
if(selectcanvas3D==1)
	{
	selectcanvas3D=0;
	return
	}
if(dobj){
if(dobj.id=="mvrot")
{
dobj.style.top=dobj.offsetParent.firstChild.offsetHeight/2-4+"px";
dobj.style.left=dobj.offsetParent.firstChild.offsetWidth-8+"px";
myt=dobj.offsetParent.title.split(".");
if(plusang!=0)
{
af=plusang;
if(af>=360)af-=360;
dobj.offsetParent.title=myt[0]+'.'+myt[1]+'.'+myt[2]+'.'+myt[3]+'.'+af;
plusang=0;
}
}
n ? dobj.style.opacity=1 : dobj.style.filter="alpha(opacity=100)";




if(dobj.id.indexOf("ob")!=-1||dobj.id=="mv"||dobj.id=="mvrot"){
dg("divinfosizex").style.display='none';
dg("divinfosizey").style.display='none';
if ((parseInt(dobj.style.left)+parseInt(dobj.style.width))>1288)dobj.style.left=1296-parseInt(dobj.style.width)+"px";
change(dobj);
change(dobj);
if(dobj.id!="mv"&&dobj.id!="mvrot")alorsaff(dobj);
}
dobj="";
}
return isdrag=false;
}

function change(xx){
if(xx.id=="mv"||xx.id=="mvrot"){xx=xx.offsetParent;}
if (xx=="fci")	   {tit=dg(xx).alt;e=0;a="ciel";}
else if(xx=="fso"){tit=dg(xx).alt;e=0;a="sol";}
else if(xx=="fto"){tit=dg(xx).alt;e=0;a="tou";}
else if(xx=="env"){tit=dg(xx).alt;e=0;a="env";}
else if(xx.id=="ammo1"||xx.id=="ammo2"){tit=xx.value;e=0;a=xx.id;}
else if(xx.id=="inputmapname"){tit=xx.value;e=0;a="mapname";}
else{
tit=xx.title;
a=xx.id;
e=parseInt(xx.style.left)*2+","+parseInt(xx.style.top)*2+","+parseInt(xx.style.width)*2+","+parseInt(xx.style.height)*2+","+parseInt(xx.style.zIndex);
}
if(tit.split(',')[0]=='mur') // pour les murspe
	{
	if(xx.childNodes[1])
		{
		e+=','+xx.childNodes[1].innerHTML;
		}
		
	}
if(a){
var ded=dg('mess');
plce = ded.value.indexOf(a+",",0);
plce2 =ded.value.indexOf("\n",plce);// bug si la fin du buffer ne se finit pas par \n
if(plce==-1)
	{
	ded.value=a+","+e+"\r\n"+ded.value;
	mess2_3D_obj(a+","+e)
	}
else {
var avi = ded.value.substring(plce,plce2);
ded.value=ded.value.replace(avi,a+","+tit+","+e);
	if(a=='ciel'||a=='sol'||a=='tou'||a=='env')
		{ // on recharge tt pour les pb d'affichage de ces param.
		 mess2_3D()
		}
else mess2_3D_obj(a+","+tit+","+e)
}}

}





function nvca(nomelem,ta,col,sup,posx,posy,i,zind,murspe){

if (nomelem=="obj"&&col=='')
	{
	if(dg('obj').alt=="ct.ct.64.64")
		{
		nvca('count',24,'#8888dd');
		return;
		}
	if(dg('obj').alt=="terro.terro.64.64")
		{
		nvca('terro',24,'#dd8888');
		return;
		}
	}


if (sup) caisseload=1;else caisseload=0;
if (!sup) sup=ta;
nc=nomelem;

if(!i){for(var i=1;dg('ob'+i);i++);i="ob"+i;}
if (nomelem=="mur") nomelem=nomelem+","+dg('txtb').alt;
if (nomelem=="caisse") nomelem=nomelem+","+dg('cai').alt;
if (nomelem=="obj") {if(caisseload)nomelem=col; else nomelem=nomelem+","+dg('obj').alt;}
var divParent = dg('tst'); 



var nDiv = document.createElement('div'); 
nDiv.style.position="absolute";
nDiv.className="tra";
nDiv.id=i;
nDiv.style.cursor="move";
if (col.length==7) nDiv.style.backgroundColor=col;

if (!posx)posx=divParent.offsetWidth/2+divParent.scrollLeft;
if (!posy) posy=divParent.offsetHeight/2+divParent.scrollTop;

nDiv.style.left=posx+"px";
nDiv.style.top=posy+"px";
nDiv.style.width=sup+"px";
nDiv.style.height=ta+"px";

nDiv.title=nomelem;

divParent.appendChild(nDiv);
nDiv.style.zIndex="9"; //max ex: pour les armes

if(nomelem=="count"){
var nouveauLabel = document.createElement('img');
nouveauLabel.src="gign.gif";
nouveauLabel.style.width="24px";
nouveauLabel.style.height="24px";
nDiv.style.zIndex="5";
nDiv.appendChild(nouveauLabel);
}
else if(nomelem=="terro"){
var nouveauLabel = document.createElement('img');
nouveauLabel.src="guerilla.gif";
nouveauLabel.style.width="24px";
nouveauLabel.style.height="24px";
nDiv.style.zIndex="5";
nDiv.appendChild(nouveauLabel);
}

myt=nc.split(",");

if(nc=="caisse"||myt[0]=="caisse"){
var nouveauLabel = document.createElement('img');
if(myt[1]) t="texture/t/"+myt[1].split('&')[0]+".jpg";
else {t=dg('cai').src;}
if (caisseload)
{t1=sup;t2=ta;}
else
{t1=dg('cai').width/2;
t2=dg('cai').height/2;}
nouveauLabel.src=t
nouveauLabel.style.width=t1;
nouveauLabel.style.height=t2;
nDiv.style.zIndex="2";
nDiv.style.width=t1;
nDiv.style.height=t2;
nDiv.appendChild(nouveauLabel);
}

if(nc=="obj"){
if(caisseload) {infoobj=nomelem.split(".");t1=sup;t2=ta;}
else {t=dg('obj');infoobj=t.alt.split(".");t1=infoobj[2]/2;t2=infoobj[3]/2;}
	
if(!(infoobj[1]=="bpisc"||infoobj[1]=="bpisc2"||infoobj[1]=="bglas"||infoobj[1]=="bglas2"||infoobj[4])&&infoobj[1].substring(0,3)!="toi")
{
var nouveauLabel = document.createElement('img');
nouveauLabel.src="texture/obj/"+infoobj[1]+".png";
nouveauLabel.style.width=infoobj[2]/2;
nouveauLabel.style.height=infoobj[3]/2;
nDiv.style.zIndex="2";
nDiv.style.width=t1;
nDiv.style.height=t2;
nDiv.appendChild(nouveauLabel);
}

if (infoobj[1].substring(0,3)=="toi"){ // les toits


	nDiv.style.width=t1;
	nDiv.style.height= t2;
	var canvas = document.createElement('CANVAS');
    canvas.setAttribute('width', infoobj[2]/2);
    canvas.setAttribute('height', infoobj[3]/2);
	nDiv.appendChild(canvas);




MAJtoi(nDiv)

var toit=1;
}

if(!toit)toit=0;

if ((infoobj[0].charAt(0)=="b"||infoobj[1].charAt(0)=="b"||toit)&&infoobj[1]!="bcrate09a")
{
	nDiv.style.backgroundImage="url(cadr.gif)";
	var nDiv2 = document.createElement('div');
	nDiv2.style.backgroundColor="#ff8888";
	nDiv2.style.position="absolute";
	nDiv2.className="tra";
	nDiv2.id="mv";
	nDiv2.style.cursor="nw-resize";
	nDiv2.style.backgroundImage="url(res.png)";
	nDiv2.style.top=t2-8+"px";
	nDiv2.style.left=t1-8+"px";
	nDiv2.style.width=8+"px";
	nDiv2.style.height=8+"px";
	nDiv.style.zIndex="1";
	nDiv.appendChild(nDiv2);
}


if (infoobj[0]=="bpisc"||infoobj[1]=="bpisc") nDiv.style.backgroundImage="url(texture/obj/bpisc.png)";
if (infoobj[0]=="bpisc2"||infoobj[1]=="bpisc2") nDiv.style.backgroundImage="url(texture/obj/bpisc2.png)";
if (infoobj[0]=="bglas"||infoobj[1]=="bglas")nDiv.style.backgroundImage="url(texture/obj/glassblue2.png)";
if (infoobj[0]=="bglas2"||infoobj[1]=="bglas2")nDiv.style.backgroundImage="url(texture/obj/bglassblue2.png)";


if(infoobj.length>=5&&infoobj[4]!='-1'){

	nDiv.style.width=infoobj[2]/2+"px";
	nDiv.style.height= infoobj[3]/2+"px";
	var canvas = document.createElement('CANVAS');
    canvas.setAttribute('width', infoobj[2]/2);
    canvas.setAttribute('height', infoobj[3]/2);
	nDiv.appendChild(canvas);
	
	if (!canvas.getContext){alert("Эта функция не работает с IE");deleteelem(nDiv);return;}
	
	var nDiv2 = document.createElement('div');
	nDiv2.style.backgroundColor="#ff8888";
	nDiv2.style.position="absolute";
	nDiv2.className="tra";
	nDiv2.id="mvrot";
	nDiv2.style.cursor="crosshair";
	nDiv2.style.backgroundImage="url(rot.png)";
	nDiv2.style.top=t2/2-4+"px";
	nDiv2.style.left=t1-8+"px";
	nDiv2.style.width=8+"px";
	nDiv2.style.height=8+"px";
	nDiv.style.zIndex="1";
	nDiv.appendChild(nDiv2);
	
	MAJangle(nDiv2,infoobj[1],infoobj[4])
}

}
if(nc=="mur"||myt[0]=="mur"){

var nDiv2 = document.createElement('div');
nDiv2.style.backgroundColor="#ff8888";
nDiv2.style.position="absolute";
nDiv2.className="tra";
nDiv2.id="mv";
nDiv2.style.cursor="nw-resize";
nDiv2.style.backgroundImage="url(res.png)";
nDiv2.style.top=ta-8+"px";
nDiv2.style.left=sup-8+"px";
nDiv2.style.width=8+"px";
nDiv2.style.height=8+"px";
nDiv.appendChild(nDiv2);

nDiv.style.backgroundImage="url(texture/t/"+nDiv.title.split(',')[1].split('&')[0]+".jpg)";



if(nDiv.title.indexOf("plaf")!=-1)
{
	nDiv.style.zIndex="10";
	var texpla=nDiv.title.split("-");
	nDiv.style.backgroundImage="url(texture/t/"+texpla[1]+".jpg)";
}
else 
{
nDiv.style.zIndex="1";
if(minmur!=0||maxmur!=128||murspe)
	{
	var spanmur = document.createElement('span');
	spanmur.className="spannoaff";

	murspe ? spanmur.innerHTML=murspe : spanmur.innerHTML=minmur+"-"+maxmur;
	nDiv.appendChild(spanmur);
	}
}
}
if(nc=="poly"||myt[0]=="poly"){
nDiv.style.backgroundColor="";
	nDiv.style.width=128+"px";
	nDiv.style.height= 128+"px";
	var canvas = document.createElement('CANVAS');
    canvas.setAttribute('width', 128);
    canvas.setAttribute('height', 128);
	nDiv.appendChild(canvas);
	
	if (!canvas.getContext){alert("Эта функция не работает с IE");deleteelem(nDiv);return;}
	
var nDiv2 = document.createElement('div'); //resize
nDiv2.style.position="absolute";
nDiv2.className="tra";
nDiv2.id="mv";
nDiv2.style.cursor="nw-resize";
nDiv2.style.backgroundImage="url(res.png)";
nDiv2.style.top=ta-8+"px";
nDiv2.style.left=sup-8+"px";
nDiv2.style.width=8+"px";
nDiv2.style.height=8+"px";
nDiv.appendChild(nDiv2);

var nDiv2 = document.createElement('div'); // plus
nDiv2.style.position="absolute";
nDiv2.style.cursor="pointer";
nDiv2.style.backgroundImage="url(test.gif)";
nDiv2.style.width=8+"px";
nDiv2.style.height=8+"px";
nDiv2.style.zIndex=6;
nDiv.appendChild(nDiv2);

var nDiv2 = document.createElement('div'); // moins

nDiv2.style.position="absolute";
nDiv2.style.cursor="pointer";
nDiv2.style.backgroundImage="url(test2.gif)";
nDiv2.style.width=8+"px";
nDiv2.style.height=8+"px";
nDiv2.style.zIndex=6;
nDiv.appendChild(nDiv2);
// Cr�er les 5 points
for(var ip=0;ip<5;ip++)
	{
	var nDiv2 = document.createElement('div');
	nDiv2.style.position="absolute";
	nDiv2.className="tra";
	nDiv2.id="mvpoint";
	nDiv2.style.cursor="crosshair";
	nDiv2.style.backgroundImage="url(rot.png)";
	if(ip==0)
		{
		nDiv2.style.left=64+"px";
		nDiv2.style.top=20+"px";
		}
	else if(ip==1)
		{
		nDiv2.style.left=32+"px";
		nDiv2.style.top=30+"px";
		}
	else if(ip==2)
		{
		nDiv2.style.left=96+"px";
		nDiv2.style.top=30+"px";
		}
	else if(ip==3)
		{
		nDiv2.style.left=40+"px";
		nDiv2.style.top=100+"px";
		}
	else if(ip==4)
		{
		nDiv2.style.left=84+"px";
		nDiv2.style.top=100+"px";
		}
	nDiv2.style.width=8+"px";
	nDiv2.style.height=8+"px";
	nDiv.style.zIndex=4;
	nDiv.appendChild(nDiv2);
	}
MAJpoli(nDiv)
}

if(!zind) nDiv.style.zIndex=parseInt(nDiv.style.zIndex)+10*parseInt(dg('etage').value);
else nDiv.style.zIndex=zind;

}

function MAJpoli(div)
{
var ta=div.offsetHeight;
var sup=div.offsetWidth;

var canvas=div.childNodes[0]
var bplus=div.childNodes[2]
var bmoins=div.childNodes[3]

bplus.style.top=ta+2+"px";
bplus.style.left=sup-24+"px";

bmoins.style.top=ta+2+"px";
bmoins.style.left=sup-12+"px";
}

function MAJtoi(div) //preload
{
var timg=div.title.split('.')[5];

if(!timg)timg="=0cstrike_mj2sg";
var timg="texture/t/"+timg+".jpg";

var tmp_img = new Image();
tmp_img.onload=function() {    MAJtoi2(div)  }
tmp_img.src = timg;
}

function MAJtoi2(div) // load
{
var x=div.offsetWidth;
var y=div.offsetHeight;
div.firstChild.setAttribute('width', x);
div.firstChild.setAttribute('height', y);
var timg=div.title.split('.')[5];
var type=div.title.split('.')[1];

if(!timg)timg="=0cstrike_mj2sg";
var timg="texture/t/"+timg+".jpg";


  
var ctx=div.firstChild.getContext('2d');
var img = new Image();
img.src = timg;
var pat = ctx.createPattern(img, "repeat");
ctx.translate(0, 0);
ctx.save();

if(type=="toi1"||type=="toi9")
{
	with (ctx) {
	  fillStyle = pat;
	  beginPath();          // triangle
	  moveTo(0, 0);
	  lineTo(x, y);
	  lineTo(0, y);
	  if(type=="toi1")		rotate(90 * Math.PI / 180);
	  else if(type=="toi9")	;
	  stroke();
	  fill();
	}
	ctx.restore();
	ctx.save();
	var pat = ctx.createPattern(img, "repeat");
	with (ctx) {
	ctx.save();
	fillStyle = pat;
	beginPath();          // triangle
	moveTo(0, 0);
	lineTo(x, y);
	lineTo(x, 0);
	if(type=="toi1")		rotate(180 * Math.PI / 180);
	else if(type=="toi9")	rotate(270 * Math.PI / 180);
	stroke();
	fill();
	}
}
else if(type=="toi2"||type=="toi4"||type=="toi6"||type=="toi8")
{
	with (ctx) {
	  fillStyle = pat;
	  beginPath();
	  moveTo(0, 0);
	  lineTo(x, 0);
	  lineTo(x, y);
	  lineTo(0, y);
	  if(type=="toi2")		rotate(180 * Math.PI / 180);
	  else if(type=="toi4")	rotate(90 * Math.PI / 180);
	  else if(type=="toi6")	rotate(270 * Math.PI / 180);

	  stroke();
	  fill();
	}
}
else if(type=="toi3"||type=="toi7")
{
	with (ctx) {
	  fillStyle = pat;
	  beginPath();          // triangle
	  moveTo(0, 0);
	  lineTo(x, 0);
	  lineTo(0, y);
	  if(type=="toi3")		rotate(180 * Math.PI / 180);
	  else if(type=="toi7")	rotate(90 * Math.PI / 180);
	  stroke();
	  fill();
	}
	ctx.restore();
	ctx.save();
	var pat = ctx.createPattern(img, "repeat");
	with (ctx) {
	ctx.save();
	fillStyle = pat;
	beginPath();          // triangle
	moveTo(x, 0);
	lineTo(0, y);
	lineTo(x, y);
	  if(type=="toi3")		rotate(270 * Math.PI / 180);
	  else if(type=="toi7")	;
	stroke();
	fill();
	}
}
else if(type=="toi5")
{
	with (ctx) {
	  fillStyle = pat;
	  beginPath();          // haut
	  moveTo(0, 0);
	  lineTo(x, 0);
	  lineTo(x/2, y/2);
	  rotate(180 * Math.PI / 180);
	  stroke();
	  fill();
	}
	ctx.restore();
	ctx.save();
	var pat = ctx.createPattern(img, "repeat");
	with (ctx) {
	ctx.save();
	fillStyle = pat;
	beginPath();          // droite
	moveTo(x, 0);
	lineTo(x, y);
	lineTo(x/2, y/2);
	rotate(270 * Math.PI / 180);
	stroke();
	fill();
	}
	ctx.restore();
	ctx.save();
	var pat = ctx.createPattern(img, "repeat");
	with (ctx) {
	ctx.save();
	fillStyle = pat;
	beginPath();          // bas
	moveTo(0, y);
	lineTo(x/2, y/2);
	lineTo(x, y);
	stroke();
	fill();
	}
	ctx.restore();
	ctx.save();
	var pat = ctx.createPattern(img, "repeat");
	with (ctx) {
	ctx.save();
	fillStyle = pat;
	beginPath();          // gauche
	moveTo(0, 0);
	lineTo(x/2, y/2);
	lineTo(0, y);
	rotate(90 * Math.PI / 180);
	stroke();
	fill();
	}
}
}


function MAJtoihigh(q,x)
{
var nom=bufdel.title;
var qobj=nom.split(",");
var qoption=qobj[1].split(".");
var val;
if(!qoption[4])qoption.push("-1");
if(!qoption[5])qoption.push("=0cstrike_mj2sg");
if(!qoption[6])qoption.push("0-144");

var min=qoption[6].split('-')[0];
var max=qoption[6].split('-')[1];
if(q=='min')
{
val=min+'-'+x;
}
else if(q=='max')
{
val=x+'-'+max;
}
else alert('err MAJtoihigh : no q');
qoption[6]=val;
bufdel.title=qobj[0]+','+qoption.join('.');
change(bufdel);
}



function compil()
{
	inf=dg('mess').value;
	var nbcar=inf.length
	
	if((parseInt(inf.indexOf("terro"))+parseInt(inf.indexOf("count")))<0)alert("Нет CT нет Terro, компилировать бесполезно ...");
	else
	{
	my_form = dg('leform');
	/*
	if(dg("premierserv").checked==true)var fastcompil=0;
	else fastcompil=1;

	if(fastcompil&&sebup&&nbcar>maxnbcar)my_form.action="http://81.57.71.16/compil/compil.php?l=ru";
	else my_form.action="compil/compil.php?l=ru";
	*/
	// AVIRER : TEST EN LOCAL
	my_form.action="/compil/compil.php?l=ru";
	
	window.open("", "popup", "height=440,width=640,resizable");
	my_form.target = "popup";
	my_form.submit();
	}
}


function prop(a)
{
var d = dg(a);
if (d.style.display=='none')
	{
	prop_aff(d)
	}
else{
prop_hid(d)
}
if(a=="propmap") aff(1);
}

function prop_aff(e)
{
if(!e.id)a=dg(e);
else a=e;
a.style.display='block';

if(a.id=="saveme"||a.id=='loadme')
	{
	if(a.id=="saveme")
		{
		var x=dg("butsaveme").offsetLeft
		prop_hid("loadme")
		}
	else 
		{
		var x=dg("butloadme").offsetLeft
		prop_hid("saveme")
		}
	
	a.style.left=2+x+'px';
	a.style.top=-1+dg("butloadme").offsetTop+dg("butloadme").offsetHeight+'px';
	}
}

function prop_hid(e)
{
if(!e.id)e=dg(e);
else e=e;

if(e.id=="saveme"||e.id=='loadme')
	{
	prop_elemtime=e;
	setTimeout('prop_hid_time()',50);
	setTimeout('prop_hid_time()',2000);
	}
else e.style.display='none';
}

prop_elemtime='';

function prop_hid_time()
{
var d=prop_elemtime;

var left=d.offsetLeft;
var top=d.offsetTop;
if(left<mousex&&mousex<left+d.offsetWidth&&top<mousey&&mousey<top+d.offsetHeight) return;
d.style.display='none';
}

var ar;
function aff(rt) {
id="dd"+rt;
var d = dg(id);
	for (var i = 1; i<=6; i++) {
		if (dg('dd'+i))
			{
			ledd=dg('dd'+i).style;

			ledd.backgroundImage="url(pngt2.png)";
			ledd.color ="#333";
			if(dg('dd'+i+'e').src.indexOf("pngt2end")==-1)
				dg('dd'+i+'e').src="pngt2end.png";
			if (dg('propmap'+i)) {dg('propmap'+i).style.display='none';}
			}
		}
if (d) {
dg('dd'+rt).style.backgroundImage="url(pngt3.png)";
if (dg("dd"+rt+'e'))dg("dd"+rt+'e').src="pngt3end.png"

dg('dd'+rt).style.color="#000";
ledd=dg('propmap'+rt);
ledd.style.display='block';
n ? ledd.style.opacity=.1 : ledd.style.filter="alpha(opacity=10)";
ar=ledd
jol();
}
}

function jol(){
a=ar;
if(n)act=a.style.opacity*100;
else act=a.style.filter;
act+=20;
n ? a.style.opacity=act/100 : a.style.filter="alpha(opacity="+act+")";
if(act<100) setTimeout('jol()',30);
}


function chci(a,c){
dg("texturepack").style.display="none";

if(c=="changetext")
{
bufdel.style.backgroundImage="url(texture/t/"+a.alt+".jpg)";
var tit=bufdel.title;
var titsplit=tit.split(',');

/////////////////////// CHANGEMENT DE TEXTURE
if(titsplit[0]=="mur")
{
if(titsplit[1].indexOf("plaf")!=-1) //plafond
	{
	var titsplit2=titsplit[1].split('-');
	bufdel.title="mur,plaf-"+a.alt+"-"+titsplit2[1]+'-'+titsplit2[2];
	}
else bufdel.title="mur,"+a.alt;
}
else if(titsplit[0]=="caisse")
{
bufdel.firstChild.src="texture/t/"+a.alt+".jpg";
bufdel.title="caisse,"+a.alt;
}


change(bufdel);
return;
}
if(c=="changetextroof")
{

var tit=bufdel.title;
var titsplit=tit.split(',');
var objsplit=titsplit[1].split('.');
objsplit[4]='-1';
objsplit[5]=a.alt;

/////////////////////// CHANGEMENT DE TEXTURE
bufdel.title=titsplit[0]+','+objsplit.join(".");
var i=2;
while(titsplit[i])
{
alert(titsplit[i]);
bufdel.title+=","+titsplit[i];
i++;
}

MAJtoi(bufdel);
change(bufdel);
return;
}
if (!c) c="fci";
dg(c).src=a.src;
dg(c).alt=a.alt;
if (c=="cai") prop('affcais');
if (c=="obj") prop('affobj');
if (c=="txtb"){dg('butcrp').value="Создать стену";dg("divselmur").style.display='block';}


if (c=="fci"||c=="fso"||c=="fto"||c=="env") change(c);
}


function sv(a){
if (!n){alert("Эта функция не работает с IE");return;}
av1=dg('mess').value;
av2="";
if (a==1){
while(av2!==av1)
{
av2=av1;
av1=av1.replace("\n","|");
av1=av1.replace("\r","");
}

localStorage.setItem('savemap', JSON.stringify(av1));

}
else if (a==2)
{


dg('textinf').value=dg('mess').value;

var dl_namemap = lastgoodname
if(!dl_namemap) dl_namemap = "wo_map"

download(dl_namemap+".txt",dg('mess').value);
return;



}
else{
av1=lit_cook('savemap');
chargeinfo(av1);
}
}



function download(filename, text) {
var element = document.createElement('a');
element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(text));
element.setAttribute('download', filename);

element.style.display = 'none';
document.body.appendChild(element);

element.click();

document.body.removeChild(element);
}


function chargefichier(fic)
{
chargeinfo(file("saveload/"+fic+".txt"));
}


function chargeinfo(av1)
{

dg('mess').value="" //debug black screen
deleteTOUT3D(); //debug black screen
mess2_3D() //debug black screen

minmur=0,maxmur=128;
dg("sel1").style.top="128px";
dg("sel2").style.top="0px";
dg("inputmapname").value='';
var ixl,ix;
av2="";
while(av2!==av1)
{
av2=av1;
av1=av1.replace("|","\n");
}
dg('mess').value=av1;
av1=dg('mess').value;
t=dg('tst');
for(var i=1;i<5000;i++)
	{
	if(dg('ob'+i)){
	y=dg('ob'+i);
	t.removeChild(y);}
	}
var mytool=av1.split("\n"),nmytool=mytool.length,tx="texture/",no,t1,myt,m4,m5,m6,m7,r,n;
for(i=0;i<nmytool;i++)
	{
	myt=mytool[i].split(",");
	if(mytool[i]!=""){
	no=myt[0];
	t1=myt[1];
	if (no.indexOf("ob")!=-1) {
					m4=myt[4]/2;m5=myt[5]/2;m6=myt[6]/2;if(myt[7])m7=myt[7];else m7=0;
					r=t1+","+myt[2];
					n=myt[3]/2;
					if(t1=="terro"){nvca(t1,24,'#dd8888','',myt[2]/2,n,no,myt[6]);}
					if(t1=="count"){nvca(t1,24,'#8888dd','',myt[2]/2,n,no,myt[6]);}
					if(t1=="mur"){nvca(r,m6,'#888888',m5,n,m4,no,m7,myt[8]);}
					if(t1=="caisse"){nvca(r,m6,'#cccc22',m5,n,m4,no,m7);}
					if(t1=="arm"){nvca(r,16,'#888888','',n,m4,no,m7);}
					if(t1=="obj"){nvca(t1,m6,r,m5,n,m4,no,m7);}
					}

	if(no=="ciel"){dg('fci').src=tx+"ciel/"+t1+".jpg";}
	if(no=="sol"){dg('fso').src=tx+"t/"+t1+".jpg";}
	if(no=="tou"){dg('fto').src=tx+"t/"+t1+".jpg";}
	if(no=="env"){dg('env').src=tx+"map/"+t1+".jpg";}
	if(no=="ammo1"||no=="ammo2")
	{
	dg("specialammo").checked=true;
	dg("cachearme").style.display='block';
	ixl=t1.length;
		for(ix=0;ix<ixl;ix++)
		{
		coche(no+ix,t1.substr(ix,1));
		}
	}
	if(no=="mapname"){dg("inputmapname").value=t1;lastgoodname=t1}
	}

}
//deleteTOUT3D();
mess2_3D()
}

function coche(q,v)
{
q=dg(q);
if(q.type=='checkbox')
{

if (v&&v!='0'){q.checked=true;}
else q.checked=false;
}
else if(q.nodeName=='SELECT')
{
q.value=v;
}
}

function lit_cook(nom) {

var retrievedObject = localStorage.getItem('savemap');

if(retrievedObject)
	return JSON.parse(retrievedObject);
else
	{
	return "ciel,TrainYard,0\nsol,out_pave2,0\ntou,-0csSandWall,0\nenv,map1,0\n";
	}

}

document.onmousedown=selectmouse;
document.onmouseup=mouseup;

function mousemv(e){
dobj = n ? e.target : event.srcElement;
mousex = n ? e.clientX  : event.clientX;
mousey = n ? e.clientY  : event.clientY;
myt=dobj.title.split(",");
pr=dg('prearm').style;
if (myt[0]=="arm"){
pr.display='block';
pr.left=mousex+8+"px";
pr.top=mousey+8+"px";
opaci+=10;
if (opaci>80) opaci=80;
n ? pr.opacity=opaci/100 : pr.filter="alpha(opacity="+opaci+")";
taba=["mp5","tmp","p90","mac10","ak47","sig552","m4a1","steyraug","scout","g3","artic","m3","xm1014","m249","fla","gre","","kev","smo"];
dg('prearm2').src="arm/"+taba[myt[1]]+".jpg"
}
else {pr.display='none';opaci=0;}
}
var opaci=0;

function file(fichier)
{
if(window.XMLHttpRequest) // FIREFOX
xhr_object = new XMLHttpRequest();
else if(window.ActiveXObject) // IE
xhr_object = new ActiveXObject("Microsoft.XMLHTTP");
else
return(false);
xhr_object.open("GET", fichier, false);
xhr_object.send(null);
if(xhr_object.readyState == 4) return(xhr_object.responseText);
else return(false);
}
function envoi(){
var currentTime2 = new Date()
now=currentTime2.getTime();


var xhr = new XMLHttpRequest();

xhr.open("GET", "aja.php?t="+parseInt((now-debut)/1000)+'&c='+clic);
xhr.send(null);
xhr.onload = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
            } else {
                console.error(xhr.statusText);
            }
        }
    };
}

function lmap(a)
{
dg('etage').value=0;
if (a=='f'){
/*
dg('textinf').value=''
dg('butsave').style.display='block';
prop("infosave");
*/

my_form = dg('leform');
my_form.action="sl-l.php?t=l";
window.open("", "save-load", "height=75,width=320,resizable");
my_form.target = "save-load";
my_form.submit();




return;
}
if (!n){alert("Эта функция не работает с IE");return;}
t=dg('tst');
var bufferload="";
for(var i=1;i<5000;i++)
	{
	if(dg('ob'+i)){
	y=dg('ob'+i);
	t.removeChild(y);}
	}
if (a=='r')
{bufferload=file("lmap.php");}
else
{bufferload=file("lmap.php?nmap="+dg('quelmap').value);}
chargeinfo(bufferload);
}


function eta(){
for(var i=1;i<5000;i++)
{
if(dg('ob'+i))
	{
	alorsaff(dg('ob'+i));
	}
}
}
function alorsaff(obj)
{
	etaa=dg("etage").value;
	if(parseInt(obj.style.zIndex)>=(etaa-1)*10&&parseInt(obj.style.zIndex)<=10+(etaa-1)*10)
	{
	obj.style.display="block";obj.style.opacity=0.3;
	if(obj.title.indexOf("plaf")!=-1)obj.style.opacity=1;
	if(obj.title.indexOf("plaf")!=-1&&parseInt(obj.style.zIndex)+10==etaa*10)obj.style.display="none";
	}
	else if(parseInt(obj.style.zIndex)>=etaa*10&&parseInt(obj.style.zIndex)<=10+etaa*10)
	{
	obj.style.display="block";obj.style.opacity=1;
	if(obj.title.indexOf("plaf")!=-1)obj.style.opacity=0.5;
	}
	else {
	obj.style.opacity=1;
	obj.style.display="none";
	}
}

document.oncontextmenu = ejs_context_open;
var bufdel;
var bufcpy;
var bufcpy2;
function ejs_context_open(e)
{
var fobj       = n ? e.target : event.srcElement;
var topelement = n ? "HTML" : "BODY";
	
if (fobj.id=="textinf") return true;
	
while (fobj.tagName != topelement && fobj.className != "tra"&&fobj.id!="tst")
{
fobj = n ? fobj.parentNode : fobj.parentElement;
}
if (!(fobj.parentNode.id=="tst"||fobj.id=="tst")) return(false);

if (fobj.id.indexOf("ob")!=-1)
{
bufdel=fobj;
bufcpy=fobj.title+","+parseInt(fobj.style.width)+","+parseInt(fobj.style.height);
if(fobj.title.split(',')[0]=='mur') // pour les murspe
	{
	if(fobj.childNodes[1])
		{
		bufcpy+=','+fobj.childNodes[1].innerHTML;
		}
		
	}
}
else bufdel="";
	
	
objsty=dg("cont_box").style;
ejs_context_x = n ? e.pageX : event.x+document.body.scrollLeft;
ejs_context_y = n ? e.pageY : event.y+document.body.scrollTop;
objsty.left = ejs_context_x-100;
objsty.top = ejs_context_y-40;
objsty.visibility = "visible";

var queltype=fobj.title.split(',')[0]
if(queltype=="obj")var quelobj=fobj.title.split(',')[1].split('.')[1];
else var quelobj="";
if(queltype=="mur"||queltype=="caisse"||quelobj.substring(0,3)=="toi")
{
	dg("boutonchangetext").style.display='block';
	dg("boutonoption").style.display='block';
}
else
{
	dg("boutonchangetext").style.display='none';
	dg("boutonoption").style.display='none';
}

return false;
}

function ejs_context_close()
{
dg("cont_box").style.visibility = "hidden";	
}


function tch(a,b){
if(!n) return;
if(n)act=a.style.opacity*100;
else act=a.style.filter;
if(b)act+=10;else act-=10;
n ? a.style.opacity=act/100 : a.style.filter="alpha(opacity="+act+")";
if(b)  {if(act<100) setTimeout(function() { tch(a,1); },15);}
else {if(act>30) setTimeout(function() { tch(a,0); },15);}
}

function ct(o)
{
if (o=='c') {bufcpy2=bufcpy;}
else if (o=='d') {if(bufdel) deleteelem(bufdel);}
else if (o=='p'&&bufcpy2) {
ad=bufcpy2.split(",");
t1=ad[0];
m5=ad[2];
m6=ad[3];
xx = 8*(parseInt((ejs_context_x-8)/8))+dg('tst').scrollLeft;
yy = 8*(parseInt((ejs_context_y-24)/8))+dg('tst').scrollTop;
r=t1+","+ad[1];
for(var i=1;dg('ob'+i);i++);i="ob"+i;
if(t1=="terro"){nvca(t1,24,'#dd8888','',xx,yy,i);}
if(t1=="count"){nvca(t1,24,'#8888dd','',xx,yy,i);}

if(t1=="mur"){
if(!ad[4])ad[4]='0-128';
nvca(r,m6,'#888888',m5,xx-m5/2,yy-m6/2,i,0,ad[4]);
}
if(t1=="caisse"){nvca(r,m6,'#cccc22',m5,xx,yy,i);}
if(t1=="arm"){nvca(r,16,'#888888','',xx,yy,i);}
if(t1=="obj"){nvca(t1,m6,r,m5,xx-m5/2,yy-m6/2,i);}
change(dg(i));
change(dg(i));
}
ejs_context_close();
}

function dg(x){return document.getElementById(x);}


function chplaf(a,b)
{
if (b==0) i="plaf-desou";
else if (b==1)i="plaf-desu";
else if (b==2)i="plaf-mil";
dg(i).src=a.src;
dg(i).alt=a.alt;
}

function gplaf()
{
dg('txtb').src=dg('plaf-desu').src
dg('txtb').alt="plaf-"+dg('plaf-desu').alt+"-"+dg('plaf-desou').alt+"-"+dg('plaf-mil').alt;
prop('affplaf');
dg('butcrp').value="Создать потолок";
dg("divselmur").style.display='none';
}

function ammoa(q)
{
if(q.checked==true)
	{
	dg("cachearme").style.display="block";
	}
else
	{
	dg("cachearme").style.display="none";
	
	var ded=dg('mess');
	plce = ded.value.indexOf("ammo1,",0);
	plce2 =ded.value.indexOf("\n",plce);
	if(plce>-1)
	{
	var avi = ded.value.substring(plce,plce2+"\n");
	ded.value=ded.value.replace(avi,"");
	ded.value=ded.value.replace("\n\n","\n");
	ded.value=ded.value.replace("\n\n","\n");
	if(ded.value.charAt(0)=="\n"){ded.value=ded.value.replace("\n","");}
	}
	
	// vire ammo2
	
	plce = ded.value.indexOf("ammo2,",0);
	plce2 =ded.value.indexOf("\n",plce);
	if(plce>-1)
	{
	var avi = ded.value.substring(plce,plce2+"\n");
	ded.value=ded.value.replace(avi,"");
	ded.value=ded.value.replace("\n\n","\n");
	ded.value=ded.value.replace("\n\n","\n");
	if(ded.value.charAt(0)=="\n"){ded.value=ded.value.replace("\n","");}
	}
	
	}
	var i;
	for(i=0;i<30;i++)	if(dg('ammo1'+i))coche('ammo1'+i,0);
	for(i=0;i<30;i++)	if(dg('ammo2'+i))coche('ammo2'+i,0);
	
}


function ammo(ou,n,q)
{
var v;
if(ou==1)ou=dg("ammo1");
else if(ou==2)ou=dg("ammo2");
else alert("error mauvais select ammo");

if(q.nodeName=='INPUT')
	{
	if (q.checked==true) v=1;
	else v=0;
	}
else if(q.nodeName=='SELECT')
	{
	v=q.value;
	}
else alert("mauvais NODENAME");

var ch=ou.value.split("");
ch[n]=v;
ou.value=ch.join('');
change(ou);
change(ou);
}


var ou_element;
function texturepack(x,y)
{
if(!y)y=128
dg("texturepack").style.display='block';
if(x=='mur'){dg("texturepack_height").value=128;ou_element='txtb'}
else if(x=='desso'){dg("texturepack_height").value=0;ou_element='plaf-desou'}
else if(x=='dessu'){dg("texturepack_height").value=0;ou_element='plaf-desu'}
else if(x=='milie'){dg("texturepack_height").value=32;ou_element='plaf-mil'}
else if(x=='changetext'){dg("texturepack_height").value=y;ou_element='changetext';}
else if(x=='sol'){dg("texturepack_height").value=y;ou_element='fso';}
else if(x=='muren'){dg("texturepack_height").value=160;ou_element='fto';}
else if(x=='roof'){dg("texturepack_height").value=128;ou_element='changetextroof';}
if(!ou_element)alert("BUG pas d'element pour info");
texturepack_aff();
}


var tabtext = new Array();
function load_tabtext()
{
var i=0;
//1: cs_assault
//2: cs_dust
//3: cs_office
//4: de_aztec
//5: cstrike
//6: halflife
tabtext[i++]=new Array(128,128,1,"bcontainer1")
tabtext[i++]=new Array(256,128,1,"bcontainer2")
tabtext[i++]=new Array(256,128,1,"bcontainer3")
tabtext[i++]=new Array(128,128,1,"c_bldg1_2")
tabtext[i++]=new Array(128,128,1,"c_bldg1_3")
tabtext[i++]=new Array(128,128,1,"c_bldg2_1")
tabtext[i++]=new Array(128,128,1,"c_bldg2_2")
tabtext[i++]=new Array(128,128,1,"c_bldg2_brck")
tabtext[i++]=new Array(128,128,1,"c_bldg3_1")
tabtext[i++]=new Array(128,128,1,"c_bldg3_2")
tabtext[i++]=new Array(128,128,1,"c_bldg4_1")
tabtext[i++]=new Array(64,128,1,"c_bldg4_2")
tabtext[i++]=new Array(192,256,1,"c_bldg_4")
tabtext[i++]=new Array(128,96,1,"c_rockwall")
tabtext[i++]=new Array(64,64,1,"c_sidewlk1")
tabtext[i++]=new Array(128,128,1,"c_stone1_wndow")
tabtext[i++]=new Array(256,160,1,"c_tnnl_ccrete")

tabtext[i++]=new Array(128,240,2,"=0csSandWall")
tabtext[i++]=new Array(128,128,2,"=0Sand")
tabtext[i++]=new Array(128,256,2,"=0SandRock")
tabtext[i++]=new Array(128,240,2,"csSandWall2")
tabtext[i++]=new Array(64,64,2,"MltryCrteSd2")
tabtext[i++]=new Array(64,64,2,"MltryCrteSd")
tabtext[i++]=new Array(164,64,2,"MltryCrteTp")
tabtext[i++]=new Array(256,192,2,"SandCCrete")
tabtext[i++]=new Array(128,128,2,"SandCrtLrgSd")
tabtext[i++]=new Array(128,128,2,"SandCrtLrgTp")
tabtext[i++]=new Array(64,64,2,"SandCrtSmSd")
tabtext[i++]=new Array(64,64,2,"SandCrtSmTp")
tabtext[i++]=new Array(256,256,2,"SandRoad")
tabtext[i++]=new Array(256,256,2,"SandRoadTgt")
tabtext[i++]=new Array(256,256,2,"SandRoadTgtA")
tabtext[i++]=new Array(256,256,2,"SandRoadTgtB")
tabtext[i++]=new Array(96,32,2,"SandTrim")
tabtext[i++]=new Array(192,160,2,"SandWllDoor2")
tabtext[i++]=new Array(192,160,2,"SandWllDoor")
tabtext[i++]=new Array(128,240,2,"SandWllWndw2")
tabtext[i++]=new Array(128,240,2,"SandWllWndw3")
tabtext[i++]=new Array(128,240,2,"SandWllWndw")

tabtext[i++]=new Array(64,144,3,"calendar1")
tabtext[i++]=new Array(128,128,3,"conc33")
tabtext[i++]=new Array(256,256,3,"Core_Urban_020")
tabtext[i++]=new Array(256,256,3,"Core_Urban_023")
tabtext[i++]=new Array(256,256,3,"Core_Urban_026")
tabtext[i++]=new Array(256,256,3,"Core_Urban_027")
tabtext[i++]=new Array(256,176,3,"Core_Urban_028")
tabtext[i++]=new Array(256,192,3,"Core_Urban_036")
tabtext[i++]=new Array(256,208,3,"Core_Urban_040")
tabtext[i++]=new Array(160,256,3,"Core_Urban_051")
tabtext[i++]=new Array(256,176,3,"Core_Urban_054")
tabtext[i++]=new Array(128,256,3,"Core_Urban_055")
tabtext[i++]=new Array(176,224,3,"Core_Urban_059")
tabtext[i++]=new Array(256,128,3,"Core_Urban_061")
tabtext[i++]=new Array(144,208,3,"Core_Urban_066")
tabtext[i++]=new Array(128,192,3,"Core_Urban_067")
tabtext[i++]=new Array(32,128,3,"Core_Urban_086")
tabtext[i++]=new Array(64,128,3,"Core_Urban_090")
tabtext[i++]=new Array(64,128,3,"Core_Urban_093")
tabtext[i++]=new Array(256,256,3,"Core_Urban_111")
tabtext[i++]=new Array(256,256,3,"Core_Urban_117")
tabtext[i++]=new Array(256,256,3,"Core_Urban_120")
tabtext[i++]=new Array(256,256,3,"Core_Urban_135")
tabtext[i++]=new Array(256,256,3,"Core_Urban_136")
tabtext[i++]=new Array(256,32,3,"Core_Urban_141")
tabtext[i++]=new Array(256,32,3,"Core_Urban_142")
tabtext[i++]=new Array(256,32,3,"Core_Urban_143")
tabtext[i++]=new Array(256,32,3,"Core_Urban_144")
tabtext[i++]=new Array(256,32,3,"Core_Urban_151")
tabtext[i++]=new Array(256,32,3,"Core_Urban_152")
tabtext[i++]=new Array(256,32,3,"Core_Urban_153")
tabtext[i++]=new Array(160,256,3,"Core_Urban_173")
tabtext[i++]=new Array(256,256,3,"Core_Urban_192")
tabtext[i++]=new Array(128,64,3,"Core_Urban_198")
tabtext[i++]=new Array(256,256,3,"Core_Urban_204")
tabtext[i++]=new Array(32,32,3,"CpMonitor2")
tabtext[i++]=new Array(64,64,3,"CrdBrdSde1")
tabtext[i++]=new Array(64,64,3,"CrdBrdTop")
tabtext[i++]=new Array(96,96,3,"edge")
tabtext[i++]=new Array(128,128,3,"Graph")
tabtext[i++]=new Array(256,256,3,"hobrock")
tabtext[i++]=new Array(320,304,3,"jbRockA")
tabtext[i++]=new Array(96,128,3,"katie_poster")
tabtext[i++]=new Array(80,96,3,"magcover1")
tabtext[i++]=new Array(80,96,3,"magcover2")
tabtext[i++]=new Array(112,144,3,"magcover3")
tabtext[i++]=new Array(96,144,3,"magcover4")
tabtext[i++]=new Array(144,160,3,"of_billboard")
tabtext[i++]=new Array(64,64,3,"of_crate01a")
tabtext[i++]=new Array(64,64,3,"of_crate01b")
tabtext[i++]=new Array(64,64,3,"of_crate01c")
tabtext[i++]=new Array(64,64,3,"of_crate01d")
tabtext[i++]=new Array(64,64,3,"of_crate02a")
tabtext[i++]=new Array(128,128,3,"of_crate03a")
tabtext[i++]=new Array(256,128,3,"of_crate03b")
tabtext[i++]=new Array(256,128,3,"of_crate03c")
tabtext[i++]=new Array(256,128,3,"of_crate03d")
tabtext[i++]=new Array(256,128,3,"of_crate03top")
tabtext[i++]=new Array(80,160,3,"of_got_milk")
tabtext[i++]=new Array(128,128,3,"painting01")
tabtext[i++]=new Array(128,128,3,"painting02")
tabtext[i++]=new Array(256,128,3,"painting03")
tabtext[i++]=new Array(128,128,3,"painting04")
tabtext[i++]=new Array(128,128,3,"painting05")
tabtext[i++]=new Array(128,128,3,"painting06")
tabtext[i++]=new Array(128,128,3,"painting07")
tabtext[i++]=new Array(128,128,3,"painting08")
tabtext[i++]=new Array(128,128,3,"painting09")
tabtext[i++]=new Array(128,128,3,"painting10")
tabtext[i++]=new Array(128,128,3,"painting11")
tabtext[i++]=new Array(256,128,3,"painting12")
tabtext[i++]=new Array(128,128,3,"painting13")
tabtext[i++]=new Array(128,128,3,"painting14")
tabtext[i++]=new Array(128,128,3,"painting15")
tabtext[i++]=new Array(128,128,3,"painting16")
tabtext[i++]=new Array(128,128,3,"painting17")
tabtext[i++]=new Array(128,128,3,"painting18")
tabtext[i++]=new Array(128,128,3,"painting19")
tabtext[i++]=new Array(128,128,3,"painting20")
tabtext[i++]=new Array(160,128,3,"Smoe_Urban_059")
tabtext[i++]=new Array(256,256,3,"snow")
tabtext[i++]=new Array(256,256,3,"snow_rockcliff4")

tabtext[i++]=new Array(128,128,4,"=0AzDirt")
tabtext[i++]=new Array(128,128,4,"=0AzMoss")
tabtext[i++]=new Array(128,128,4,"=0AzWll")
tabtext[i++]=new Array(128,128,4,"AzGrass")
tabtext[i++]=new Array(256,256,4,"AzGrnd")
tabtext[i++]=new Array(256,256,4,"AzRoad")
tabtext[i++]=new Array(128,128,4,"AzStatA")
tabtext[i++]=new Array(128,128,4,"AzStatB")
tabtext[i++]=new Array(128,128,4,"AzStatC")
tabtext[i++]=new Array(96,32,4,"AzTrim")
tabtext[i++]=new Array(192,144,4,"CastSign1")
tabtext[i++]=new Array(192,144,4,"CastSign1b")
tabtext[i++]=new Array(128,128,4,"WoodCrateLid")
tabtext[i++]=new Array(64,64,4,"WoodCrateLidSm")
tabtext[i++]=new Array(128,128,4,"WoodCrateSd")


tabtext[i++]=new Array(128,128,5,"=0cstrike_ca2st")
tabtext[i++]=new Array(128,128,5,"=0cstrike_fj2dk")
tabtext[i++]=new Array(128,128,5,"=0cstrike_fr4cc")
tabtext[i++]=new Array(128,128,5,"=0cstrike_fr4gr")
tabtext[i++]=new Array(128,128,5,"=0cstrike_ma1bl")
tabtext[i++]=new Array(80,80,5,"=0cstrike_mb2gg")
tabtext[i++]=new Array(128,128,5,"=0cstrike_me2ri")
tabtext[i++]=new Array(64,64,5,"=0cstrike_mh5tl")
tabtext[i++]=new Array(128,128,5,"=0cstrike_mj2sg")
tabtext[i++]=new Array(128,128,5,"=0cstrike_mr2dr")
tabtext[i++]=new Array(128,128,5,"=0cstrike_mr2st")
tabtext[i++]=new Array(128,128,5,"=0cstrike_wa5or")
tabtext[i++]=new Array(128,192,5,"=0cstrike_wb6bk")
tabtext[i++]=new Array(128,128,5,"=0cstrike_we4al")
tabtext[i++]=new Array(128,128,5,"=0cstrike_wk4st")
tabtext[i++]=new Array(128,128,5,"=0cstrike_wr3cc")
tabtext[i++]=new Array(128,128,5,"cstrike_ce2xcng")
tabtext[i++]=new Array(128,128,5,"cstrike_ch3tile")
tabtext[i++]=new Array(128,128,5,"cstrike_cj2beam")
tabtext[i++]=new Array(128,128,5,"cstrike_cr2pln")
tabtext[i++]=new Array(64,96,5,"cstrike_de6horz")
tabtext[i++]=new Array(64,128,5,"cstrike_dj2old")
tabtext[i++]=new Array(128,128,5,"cstrike_fe2gtng")
tabtext[i++]=new Array(128,128,5,"cstrike_fe2sqrs")
tabtext[i++]=new Array(128,128,5,"cstrike_fe4crgd")
tabtext[i++]=new Array(128,128,5,"cstrike_fh4wttl")
tabtext[i++]=new Array(128,128,5,"cstrike_fj2dock")
tabtext[i++]=new Array(64,64,5,"cstrike_fp2dark")
tabtext[i++]=new Array(64,64,5,"cstrike_fp2lght")
tabtext[i++]=new Array(64,64,5,"cstrike_fp2med")
tabtext[i++]=new Array(128,128,5,"cstrike_ft2dirt")
tabtext[i++]=new Array(192,128,5,"cstrike_ft2mud")
tabtext[i++]=new Array(128,128,5,"cstrike_ft3gras")
tabtext[i++]=new Array(128,128,5,"cstrike_ft4apht")
tabtext[i++]=new Array(128,128,5,"cstrike_me1clng")
tabtext[i++]=new Array(128,128,5,"cstrike_me1grat")
tabtext[i++]=new Array(128,128,5,"cstrike_me2drst")
tabtext[i++]=new Array(128,128,5,"cstrike_me2rstw")
tabtext[i++]=new Array(96,96,5,"cstrike_me4dcln")
tabtext[i++]=new Array(128,128,5,"cstrike_me4metl")
tabtext[i++]=new Array(128,128,5,"cstrike_me4radr")
tabtext[i++]=new Array(128,128,5,"cstrike_me7caut")
tabtext[i++]=new Array(128,128,5,"cstrike_mj3shru")
tabtext[i++]=new Array(80,80,5,"cstrike_oe1bxsd")
tabtext[i++]=new Array(80,80,5,"cstrike_oe1bxtp")
tabtext[i++]=new Array(32,128,5,"cstrike_oe1lgbm")
tabtext[i++]=new Array(16,128,5,"cstrike_oe1smbm")
tabtext[i++]=new Array(128,32,5,"cstrike_oe2strr")
tabtext[i++]=new Array(64,64,5,"cstrike_oe2vent")
tabtext[i++]=new Array(64,160,5,"cstrike_oe4fnvt")
tabtext[i++]=new Array(128,128,5,"cstrike_oe4pnl")
tabtext[i++]=new Array(64,128,5,"cstrike_oe4pnlh")
tabtext[i++]=new Array(64,64,5,"cstrike_oe4vent")
tabtext[i++]=new Array(128,128,5,"cstrike_oe6tnkf")
tabtext[i++]=new Array(64,128,5,"cstrike_oe6tnks")
tabtext[i++]=new Array(64,256,5,"cstrike_wb6clmn")
tabtext[i++]=new Array(128,128,5,"cstrike_wb6fram")
tabtext[i++]=new Array(256,256,5,"cstrike_wb6pln1")
tabtext[i++]=new Array(128,128,5,"cstrike_wb6pln2")
tabtext[i++]=new Array(128,128,5,"cstrike_wb6pln3")
tabtext[i++]=new Array(256,256,5,"cstrike_wb6pln4")
tabtext[i++]=new Array(256,256,5,"cstrike_wb6wnd")
tabtext[i++]=new Array(256,256,5,"cstrike_wb6wnd2")
tabtext[i++]=new Array(128,128,5,"cstrike_we2ppwl")
tabtext[i++]=new Array(128,128,5,"cstrike_we2ribd")
tabtext[i++]=new Array(128,192,5,"cstrike_wg1ofce")
tabtext[i++]=new Array(128,128,5,"cstrike_wr4ccdr")
tabtext[i++]=new Array(128,128,5,"cstrike_wr4ccgg")
tabtext[i++]=new Array(128,128,5,"cstrike_wr4ccpn")
tabtext[i++]=new Array(128,128,5,"cstrike_wr4ccwd")
tabtext[i++]=new Array(272,192,5,"cstrike_wr4rgh")
tabtext[i++]=new Array(176,256,5,"cstrike_wr7pln")
tabtext[i++]=new Array(176,256,5,"cstrike_wr7plnf")

tabtext[i++]=new Array(128,128,6,"+0c3a1_nrc1")
tabtext[i++]=new Array(48,128,6,"+0lab1_comp10b")
tabtext[i++]=new Array(48,128,6,"+0lab1_comp10c")
tabtext[i++]=new Array(64,128,6,"+0lab1_comp10e")
tabtext[i++]=new Array(64,128,6,"+0lab1_comp9a")
tabtext[i++]=new Array(64,128,6,"+0lab1_comp9a2")
tabtext[i++]=new Array(48,128,6,"+0lab1_comp9b")
tabtext[i++]=new Array(48,128,6,"+0lab1_comp9b2")
tabtext[i++]=new Array(48,128,6,"+0lab1_comp9c")
tabtext[i++]=new Array(64,96,6,"+0lab1_pnl1")
tabtext[i++]=new Array(64,128,6,"+0lab1_pnl1b")
tabtext[i++]=new Array(64,128,6,"+0lab1_w6")
tabtext[i++]=new Array(64,128,6,"+0lab1_w6b")
tabtext[i++]=new Array(64,96,6,"+0lab1_w7")
tabtext[i++]=new Array(32,128,6,"+0laser1fall")
tabtext[i++]=new Array(48,48,6,"+0trrm_trg1")
tabtext[i++]=new Array(32,128,6,"+0waterf")
tabtext[i++]=new Array(48,48,6,"+0~drkmtllgt1")
tabtext[i++]=new Array(48,128,6,"+0~fifties_cau")
tabtext[i++]=new Array(16,64,6,"+0~fifties_lgt2")
tabtext[i++]=new Array(64,80,6,"+0~fifts_lght01")
tabtext[i++]=new Array(16,64,6,"+0~fifts_lght3")
tabtext[i++]=new Array(16,64,6,"+0~fifts_lght5")
tabtext[i++]=new Array(64,64,6,"+0~gymlight")
tabtext[i++]=new Array(64,48,6,"+0~lab1_acs1")
tabtext[i++]=new Array(64,48,6,"+0~lab1_acs2")
tabtext[i++]=new Array(96,32,6,"+0~lab1_brd5")
tabtext[i++]=new Array(48,128,6,"+0~lab1_cau")
tabtext[i++]=new Array(96,128,6,"+0~lab1_cmp2")
tabtext[i++]=new Array(64,32,6,"+0~light1")
tabtext[i++]=new Array(64,32,6,"+0~light2a")
tabtext[i++]=new Array(48,32,6,"+0~tnnl_lgt2")
tabtext[i++]=new Array(48,32,6,"+0~tnnl_lgt3")
tabtext[i++]=new Array(48,32,6,"+0~tnnl_lgt4")
tabtext[i++]=new Array(128,128,6,"+ac3a1_nrc1")
tabtext[i++]=new Array(64,96,6,"+alab1_pnl1")
tabtext[i++]=new Array(64,128,6,"+alab1_pnl1b")
tabtext[i++]=new Array(64,128,6,"+alab1_w6")
tabtext[i++]=new Array(64,128,6,"+alab1_w6a")
tabtext[i++]=new Array(64,128,6,"+alab1_w6b")
tabtext[i++]=new Array(64,96,6,"+alab1_w7")
tabtext[i++]=new Array(64,64,6,"+atnnl_gad2")
tabtext[i++]=new Array(96,48,6,"+a~autolock")
tabtext[i++]=new Array(64,16,6,"+a~elev1_pan")
tabtext[i++]=new Array(48,16,6,"+a~elev2_pan")
tabtext[i++]=new Array(48,128,6,"+a~fifties_cau")
tabtext[i++]=new Array(16,64,6,"+a~fifties_lgt2")
tabtext[i++]=new Array(64,80,6,"+a~fifts_lght01")
tabtext[i++]=new Array(64,80,6,"+a~fifts_lght06")
tabtext[i++]=new Array(16,64,6,"+a~fifts_lght3")
tabtext[i++]=new Array(64,80,6,"+a~fifts_lght4")
tabtext[i++]=new Array(16,64,6,"+a~fifts_lght5")
tabtext[i++]=new Array(32,32,6,"+a~generic78a")
tabtext[i++]=new Array(64,64,6,"+a~gymlight")
tabtext[i++]=new Array(96,32,6,"+a~lab1_brd5")
tabtext[i++]=new Array(48,128,6,"+a~lab1_cau")
tabtext[i++]=new Array(128,128,6,"=0babfl")
tabtext[i++]=new Array(128,128,6,"=0babtech7")
tabtext[i++]=new Array(128,128,6,"=0babtech7b")
tabtext[i++]=new Array(64,128,6,"=0babtech8")
tabtext[i++]=new Array(128,128,6,"=0babtech8b")
tabtext[i++]=new Array(64,64,6,"=0babtech_c5")
tabtext[i++]=new Array(64,64,6,"=0babtech_flr10")
tabtext[i++]=new Array(80,128,6,"=0baseblue")
tabtext[i++]=new Array(80,32,6,"=0c1a4_fuel")
tabtext[i++]=new Array(80,32,6,"=0c1a4_oxy")
tabtext[i++]=new Array(64,16,6,"=0c1a4_pow")
tabtext[i++]=new Array(48,128,6,"=0c1a4_w5")
tabtext[i++]=new Array(48,128,6,"=0c1a4_w6")
tabtext[i++]=new Array(64,64,6,"=0c2a4d_panel")
tabtext[i++]=new Array(128,160,6,"=0c2a4e_w1")
tabtext[i++]=new Array(128,128,6,"=0c2a4_cor2")
tabtext[i++]=new Array(160,160,6,"=0c2a4_pan1")
tabtext[i++]=new Array(80,160,6,"=0c2a4_pan2")
tabtext[i++]=new Array(128,64,6,"=0c2a4_vat1")
tabtext[i++]=new Array(128,128,6,"=0c2a4_w2")
tabtext[i++]=new Array(64,64,6,"=0crete2_flr04")
tabtext[i++]=new Array(64,64,6,"=0crete2_flr5")
tabtext[i++]=new Array(128,128,6,"=0crete4w3")
tabtext[i++]=new Array(128,128,6,"=0crete4_flr01")
tabtext[i++]=new Array(32,32,6,"=0crete4_flr1")
tabtext[i++]=new Array(128,128,6,"=0crete4_wall01")
tabtext[i++]=new Array(64,144,6,"=0crete6")
tabtext[i++]=new Array(64,80,6,"=0fifties_c")
tabtext[i++]=new Array(128,48,6,"=0fifties_case")
tabtext[i++]=new Array(128,16,6,"=0fifties_case2")
tabtext[i++]=new Array(64,64,6,"=0fifties_f01")
tabtext[i++]=new Array(64,64,6,"=0fifties_f02")
tabtext[i++]=new Array(64,64,6,"=0fifties_f03")
tabtext[i++]=new Array(64,64,6,"=0fifties_f03b")
tabtext[i++]=new Array(64,64,6,"=0fifties_w06")
tabtext[i++]=new Array(64,64,6,"=0fifties_w12")
tabtext[i++]=new Array(64,128,6,"=0fifties_w12b")
tabtext[i++]=new Array(64,64,6,"=0fifties_w13")
tabtext[i++]=new Array(64,128,6,"=0fifties_w13b")
tabtext[i++]=new Array(128,96,6,"=0fift_wall13")
tabtext[i++]=new Array(64,128,6,"=0freezer_pan1")
tabtext[i++]=new Array(64,80,6,"=0freezer_pan2")
tabtext[i++]=new Array(64,128,6,"=0genpipe1")
tabtext[i++]=new Array(128,128,6,"=0lab1_flr7")
tabtext[i++]=new Array(96,128,6,"=0lab1_w4gad")
tabtext[i++]=new Array(64,64,6,"=0lab3_flr1")
tabtext[i++]=new Array(64,64,6,"=0lab3_flr1b")
tabtext[i++]=new Array(128,128,6,"=0lab3_w6")
tabtext[i++]=new Array(128,128,6,"=0out_c3")
tabtext[i++]=new Array(144,96,6,"=0out_crt2a")
tabtext[i++]=new Array(144,96,6,"=0out_crt2b")
tabtext[i++]=new Array(96,96,6,"=0out_grnd2b")
tabtext[i++]=new Array(96,96,6,"=0out_grnd3")
tabtext[i++]=new Array(64,128,6,"=0out_grvl1")
tabtext[i++]=new Array(160,160,6,"=0out_rk3")
tabtext[i++]=new Array(192,128,6,"=0out_rk4")
tabtext[i++]=new Array(160,160,6,"=0out_rk5")
tabtext[i++]=new Array(48,80,6,"=0out_rkpath")
tabtext[i++]=new Array(128,144,6,"=0out_w3")
tabtext[i++]=new Array(48,112,6,"=0out_w5")
tabtext[i++]=new Array(48,128,6,"=0out_w5b")
tabtext[i++]=new Array(96,128,6,"=0out_wall3")
tabtext[i++]=new Array(128,160,6,"=0out_wall8")
tabtext[i++]=new Array(64,128,6,"=0out_wter")
tabtext[i++]=new Array(80,80,6,"=0silo2_c1")
tabtext[i++]=new Array(128,144,6,"=0silo2_cor2")
tabtext[i++]=new Array(80,80,6,"=0silo2_flr11")
tabtext[i++]=new Array(128,128,6,"=0silo2_p2")
tabtext[i++]=new Array(128,128,6,"=0silo2_p2b")
tabtext[i++]=new Array(80,160,6,"=0silo2_w3")
tabtext[i++]=new Array(128,208,6,"=0silo2_wall1")
tabtext[i++]=new Array(128,208,6,"=0silo2_wall2")
tabtext[i++]=new Array(128,208,6,"=0silo2_wall3")
tabtext[i++]=new Array(128,208,6,"=0silo2_wall4")
tabtext[i++]=new Array(128,128,6,"=0tnnl_c1b2")
tabtext[i++]=new Array(128,128,6,"=0tnnl_crt1")
tabtext[i++]=new Array(64,64,6,"=0tnnl_flr1b")
tabtext[i++]=new Array(128,128,6,"=0tnnl_flr7")
tabtext[i++]=new Array(128,128,6,"=0tnnl_rck1")
tabtext[i++]=new Array(128,128,6,"=0tnnl_w12a")
tabtext[i++]=new Array(128,128,6,"=0tnnl_w13a")
tabtext[i++]=new Array(32,144,6,"=0tnnl_w4")
tabtext[i++]=new Array(128,160,6,"air_c1")
tabtext[i++]=new Array(128,128,6,"babtech6")
tabtext[i++]=new Array(128,128,6,"babtech6_2")
tabtext[i++]=new Array(128,128,6,"babtech9a")
tabtext[i++]=new Array(64,16,6,"babtech_bordl7")
tabtext[i++]=new Array(32,16,6,"babtech_bordl7b")
tabtext[i++]=new Array(64,16,6,"babtech_bordl8")
tabtext[i++]=new Array(32,16,6,"babtech_bordl8b")
tabtext[i++]=new Array(64,16,6,"babtech_bordl9")
tabtext[i++]=new Array(64,64,6,"babtech_ceil02")
tabtext[i++]=new Array(96,96,6,"babtech_sildr2")
tabtext[i++]=new Array(16,80,6,"basetrim01")
tabtext[i++]=new Array(80,16,6,"basetrim02")
tabtext[i++]=new Array(80,128,6,"basewall01a")
tabtext[i++]=new Array(80,128,6,"basewall01b")
tabtext[i++]=new Array(80,128,6,"basewall01e")
tabtext[i++]=new Array(128,128,6,"basewall03a")
tabtext[i++]=new Array(128,128,6,"basewall04b")
tabtext[i++]=new Array(64,64,6,"bcrate02")
tabtext[i++]=new Array(64,48,6,"bcrate04")
tabtext[i++]=new Array(64,64,6,"bcrate06")
tabtext[i++]=new Array(64,48,6,"bcrate07")
tabtext[i++]=new Array(48,48,6,"bcrate08")
tabtext[i++]=new Array(64,64,6,"bcrate09a")
tabtext[i++]=new Array(64,64,6,"bcrate09b")
tabtext[i++]=new Array(64,64,6,"bcrate09c")
tabtext[i++]=new Array(96,128,6,"bcrate12")
tabtext[i++]=new Array(64,48,6,"bcrate14")
tabtext[i++]=new Array(64,48,6,"bcrate15")
tabtext[i++]=new Array(48,48,6,"bcrate16")
tabtext[i++]=new Array(64,48,6,"bcrate17")
tabtext[i++]=new Array(64,64,6,"bcrate18")
tabtext[i++]=new Array(64,64,6,"bcrate25")
tabtext[i++]=new Array(64,64,6,"bcrate26")
tabtext[i++]=new Array(128,144,6,"c0a0_track")
tabtext[i++]=new Array(96,128,6,"c1a0b_dr1")
tabtext[i++]=new Array(64,96,6,"c1a0b_dr1a")
tabtext[i++]=new Array(96,128,6,"c1a0b_dr2")
tabtext[i++]=new Array(64,96,6,"c1a0b_dr2a")
tabtext[i++]=new Array(96,128,6,"c1a0b_dr3")
tabtext[i++]=new Array(64,112,6,"c1a0b_dr3a")
tabtext[i++]=new Array(64,112,6,"c1a0b_dr3b")
tabtext[i++]=new Array(96,128,6,"c1a0b_dr4")
tabtext[i++]=new Array(64,112,6,"c1a0b_dr4a")
tabtext[i++]=new Array(64,112,6,"c1a0b_dr4b")
tabtext[i++]=new Array(128,128,6,"c1a0b_pan1")
tabtext[i++]=new Array(128,128,6,"c1a0b_pan2")
tabtext[i++]=new Array(128,128,6,"c1a0b_pan3")
tabtext[i++]=new Array(80,128,6,"c1a0dr1")
tabtext[i++]=new Array(80,128,6,"c1a0dr2")
tabtext[i++]=new Array(128,64,6,"c1a0_c1")
tabtext[i++]=new Array(192,144,6,"c1a0_flipsign1")
tabtext[i++]=new Array(192,144,6,"c1a0_flipsign2")
tabtext[i++]=new Array(192,144,6,"c1a0_flipsign3")
tabtext[i++]=new Array(192,144,6,"c1a0_flipsign4")
tabtext[i++]=new Array(192,144,6,"c1a0_flipsign5")
tabtext[i++]=new Array(192,144,6,"c1a0_flipsign6")
tabtext[i++]=new Array(192,144,6,"c1a0_flipsign7")
tabtext[i++]=new Array(192,144,6,"c1a0_flipsign8")
tabtext[i++]=new Array(128,128,6,"c1a0_labflr")
tabtext[i++]=new Array(128,128,6,"c1a0_labflre")
tabtext[i++]=new Array(64,64,6,"c1a0_labglu")
tabtext[i++]=new Array(256,160,6,"c1a0_labw1")
tabtext[i++]=new Array(256,160,6,"c1a0_labw2")
tabtext[i++]=new Array(256,160,6,"c1a0_labw3")
tabtext[i++]=new Array(128,160,6,"c1a0_labw4")
tabtext[i++]=new Array(128,160,6,"c1a0_labw5")
tabtext[i++]=new Array(128,128,6,"c1a0_labw7")
tabtext[i++]=new Array(128,128,6,"c1a0_labw7b")
tabtext[i++]=new Array(256,160,6,"c1a0_labw8")
tabtext[i++]=new Array(128,160,6,"c1a0_w1")
tabtext[i++]=new Array(128,160,6,"c1a0_w1d3")
tabtext[i++]=new Array(128,160,6,"c1a0_w1d4")
tabtext[i++]=new Array(128,160,6,"c1a0_w1d5")
tabtext[i++]=new Array(96,96,6,"c1a0_w2")
tabtext[i++]=new Array(128,128,6,"c1a0_w3")
tabtext[i++]=new Array(128,144,6,"c1a0_w4")
tabtext[i++]=new Array(128,160,6,"c1a0_wx")
tabtext[i++]=new Array(192,112,6,"c1a1c_w1")
tabtext[i++]=new Array(176,160,6,"c1a1c_w2")
tabtext[i++]=new Array(176,160,6,"c1a1c_w2b")
tabtext[i++]=new Array(128,128,6,"c1a1w1c")
tabtext[i++]=new Array(128,128,6,"c1a1w1d")
tabtext[i++]=new Array(128,144,6,"c1a1w1e")
tabtext[i++]=new Array(128,128,6,"c1a1w1i")
tabtext[i++]=new Array(128,144,6,"c1a1w1m")
tabtext[i++]=new Array(64,64,6,"c1a1_bktb")
tabtext[i++]=new Array(96,128,6,"c1a1_crate1")
tabtext[i++]=new Array(96,96,6,"c1a1_crate2")
tabtext[i++]=new Array(48,96,6,"c1a1_dr1")
tabtext[i++]=new Array(48,96,6,"c1a1_dr1b")
tabtext[i++]=new Array(48,96,6,"c1a1_dr2")
tabtext[i++]=new Array(160,128,6,"c1a1_dr3")
tabtext[i++]=new Array(160,128,6,"c1a1_dr3b")
tabtext[i++]=new Array(64,64,6,"c1a1_flr1")
tabtext[i++]=new Array(64,64,6,"c1a1_flr2a")
tabtext[i++]=new Array(64,64,6,"c1a1_flr2b")
tabtext[i++]=new Array(64,64,6,"c1a1_flr2c")
tabtext[i++]=new Array(128,16,6,"c1a1_trim1")
tabtext[i++]=new Array(144,16,6,"c1a1_trim2")
tabtext[i++]=new Array(128,128,6,"c1a1_w1")
tabtext[i++]=new Array(128,128,6,"c1a1_w1h")
tabtext[i++]=new Array(128,128,6,"c1a1_w1i")
tabtext[i++]=new Array(80,48,6,"c1a1_window")
tabtext[i++]=new Array(128,160,6,"c1a2_c1")
tabtext[i++]=new Array(64,64,6,"c1a2_flr1")
tabtext[i++]=new Array(64,64,6,"c1a2_flr2")
tabtext[i++]=new Array(192,96,6,"c1a2_w1")
tabtext[i++]=new Array(224,192,6,"c1a3c_map")
tabtext[i++]=new Array(128,128,6,"c1a3firedr01")
tabtext[i++]=new Array(128,128,6,"c1a3floor02")
tabtext[i++]=new Array(64,96,6,"c1a3secdr02")
tabtext[i++]=new Array(64,80,6,"c1a3ventdr01")
tabtext[i++]=new Array(64,80,6,"c1a3ventdr02")
tabtext[i++]=new Array(96,128,6,"c1a3wall01")
tabtext[i++]=new Array(96,128,6,"c1a3wall02")
tabtext[i++]=new Array(96,128,6,"c1a3wall04")
tabtext[i++]=new Array(64,64,6,"c1a3wall05")
tabtext[i++]=new Array(64,64,6,"c1a3wall06")
tabtext[i++]=new Array(64,64,6,"c1a3wall07")
tabtext[i++]=new Array(128,128,6,"c1a3wall08")
tabtext[i++]=new Array(128,128,6,"c1a3wall09")
tabtext[i++]=new Array(128,128,6,"c1a3wall10")
tabtext[i++]=new Array(192,144,6,"c1a3_dr1a")
tabtext[i++]=new Array(96,96,6,"c1a3_sign1")
tabtext[i++]=new Array(80,48,6,"c1a3_sign5")
tabtext[i++]=new Array(192,48,6,"c1a3_sign6")
tabtext[i++]=new Array(128,80,6,"c1a3_sign7")
tabtext[i++]=new Array(240,128,6,"c1a3_w1a")
tabtext[i++]=new Array(160,128,6,"c1a3_w1b")
tabtext[i++]=new Array(160,128,6,"c1a3_w1b2")
tabtext[i++]=new Array(160,128,6,"c1a3_w1c")
tabtext[i++]=new Array(160,128,6,"c1a3_w1d")
tabtext[i++]=new Array(160,128,6,"c1a3_w1e")
tabtext[i++]=new Array(160,128,6,"c1a3_w1f")
tabtext[i++]=new Array(160,128,6,"c1a3_w2a")
tabtext[i++]=new Array(160,128,6,"c1a3_w2b")
tabtext[i++]=new Array(192,128,6,"c1a4b_w1")
tabtext[i++]=new Array(192,128,6,"c1a4b_w2")
tabtext[i++]=new Array(192,112,6,"c1a4b_w3")
tabtext[i++]=new Array(192,112,6,"c1a4b_w3b")
tabtext[i++]=new Array(128,128,6,"c1a4f_w1")
tabtext[i++]=new Array(128,48,6,"c1a4i_c1a")
tabtext[i++]=new Array(192,112,6,"c1a4i_w1a")
tabtext[i++]=new Array(192,112,6,"c1a4i_w1b")
tabtext[i++]=new Array(192,112,6,"c1a4i_w1c")
tabtext[i++]=new Array(128,128,6,"c1a4tnnl1")
tabtext[i++]=new Array(128,96,6,"c1a4tnnl1c2")
tabtext[i++]=new Array(128,80,6,"c1a4tnnl1c3")
tabtext[i++]=new Array(160,128,6,"c1a4tnnl1e")
tabtext[i++]=new Array(96,48,6,"c1a4_fuel")
tabtext[i++]=new Array(240,128,6,"c1a4_w4")
tabtext[i++]=new Array(240,128,6,"c1a4_w5")
tabtext[i++]=new Array(240,128,6,"c1a4_w6")
tabtext[i++]=new Array(320,160,6,"c2a1_w1")
tabtext[i++]=new Array(192,128,6,"c2a1_w1a")
tabtext[i++]=new Array(160,80,6,"c2a1_w3")
tabtext[i++]=new Array(240,128,6,"c2a1_w4")
tabtext[i++]=new Array(128,128,6,"c2a2a_lift1")
tabtext[i++]=new Array(128,256,6,"c2a2a_lift2")
tabtext[i++]=new Array(96,64,6,"c2a2a_sign1")
tabtext[i++]=new Array(144,48,6,"c2a2a_sign2a")
tabtext[i++]=new Array(80,48,6,"c2a2a_sign2b")
tabtext[i++]=new Array(80,48,6,"c2a2a_sign2c")
tabtext[i++]=new Array(96,64,6,"c2a2a_sign4")
tabtext[i++]=new Array(128,48,6,"c2a2a_sign5a")
tabtext[i++]=new Array(128,48,6,"c2a2a_sign5b")
tabtext[i++]=new Array(128,48,6,"c2a2a_sign5c")
tabtext[i++]=new Array(128,128,6,"c2a2_dr")
tabtext[i++]=new Array(192,128,6,"c2a2_satorb")
tabtext[i++]=new Array(128,128,6,"c2a3compactor1")
tabtext[i++]=new Array(192,144,6,"c2a3icky")
tabtext[i++]=new Array(64,256,6,"c2a3_crane1")
tabtext[i++]=new Array(64,64,6,"c2a3_gar3")
tabtext[i++]=new Array(64,64,6,"c2a4d_panel")
tabtext[i++]=new Array(128,160,6,"c2a4e_w1")
tabtext[i++]=new Array(128,160,6,"c2a4e_w1b")
tabtext[i++]=new Array(128,160,6,"c2a4e_w1c")
tabtext[i++]=new Array(128,128,6,"c2a4w1c")
tabtext[i++]=new Array(128,128,6,"c2a4x_c1")
tabtext[i++]=new Array(128,128,6,"c2a4x_c2")
tabtext[i++]=new Array(128,128,6,"c2a4x_c3")
tabtext[i++]=new Array(80,128,6,"c2a4x_dr5")
tabtext[i++]=new Array(64,64,6,"c2a4x_glu")
tabtext[i++]=new Array(128,160,6,"c2a4x_h2e")
tabtext[i++]=new Array(128,128,6,"c2a4x_pan3")
tabtext[i++]=new Array(64,32,6,"c2a4_brd1")
tabtext[i++]=new Array(64,32,6,"c2a4_brd1r")
tabtext[i++]=new Array(64,32,6,"c2a4_brd1y3")
tabtext[i++]=new Array(160,160,6,"c2a4_c1")
tabtext[i++]=new Array(160,160,6,"c2a4_c2")
tabtext[i++]=new Array(128,32,6,"c2a4_conv1")
tabtext[i++]=new Array(64,64,6,"c2a4_conv2")
tabtext[i++]=new Array(96,96,6,"c2a4_dr1")
tabtext[i++]=new Array(128,64,6,"c2a4_flr1")
tabtext[i++]=new Array(128,64,6,"c2a4_flr1b")
tabtext[i++]=new Array(64,64,6,"c2a4_flr3")
tabtext[i++]=new Array(80,160,6,"c2a4_flr6")
tabtext[i++]=new Array(128,160,6,"c2a4_h2g")
tabtext[i++]=new Array(80,160,6,"c2a4_pan2")
tabtext[i++]=new Array(80,128,6,"c2a4_pan3")
tabtext[i++]=new Array(80,128,6,"c2a4_pan4")
tabtext[i++]=new Array(128,16,6,"c2a4_vat1brd")
tabtext[i++]=new Array(160,32,6,"c2a5c_pipe1")
tabtext[i++]=new Array(224,192,6,"c2a5g_map")
tabtext[i++]=new Array(128,128,6,"c2a5_dr")
tabtext[i++]=new Array(128,160,6,"c3a1b_w1a")
tabtext[i++]=new Array(128,160,6,"c3a1b_w1b")
tabtext[i++]=new Array(128,160,6,"c3a1b_w1c")
tabtext[i++]=new Array(128,160,6,"c3a1b_w2")
tabtext[i++]=new Array(128,160,6,"c3a1b_w3")
tabtext[i++]=new Array(96,96,6,"c3a1b_w7")
tabtext[i++]=new Array(128,128,6,"c3a1b_w8")
tabtext[i++]=new Array(256,128,6,"c3a1_crate1")
tabtext[i++]=new Array(256,128,6,"c3a1_crate2")
tabtext[i++]=new Array(128,128,6,"c3a1_crate3")
tabtext[i++]=new Array(256,160,6,"c3a1_w1")
tabtext[i++]=new Array(256,160,6,"c3a1_w2")
tabtext[i++]=new Array(256,160,6,"c3a1_w2a")
tabtext[i++]=new Array(256,208,6,"c3a1_w3a")
tabtext[i++]=new Array(128,128,6,"c3a1_w3c")
tabtext[i++]=new Array(256,160,6,"c3a1_w5a")
tabtext[i++]=new Array(80,96,6,"c3a2a_telred1d")
tabtext[i++]=new Array(160,160,6,"c3a2a_tnk1")
tabtext[i++]=new Array(160,160,6,"c3a2a_tnk2")
tabtext[i++]=new Array(176,144,6,"c3a2a_tnk4")
tabtext[i++]=new Array(96,128,6,"c3a2a_w1a")
tabtext[i++]=new Array(96,128,6,"c3a2a_w1d")
tabtext[i++]=new Array(96,128,6,"c3a2a_w1e")
tabtext[i++]=new Array(96,128,6,"c3a2a_w1f")
tabtext[i++]=new Array(96,128,6,"c3a2a_w1g")
tabtext[i++]=new Array(96,128,6,"c3a2a_w1h")
tabtext[i++]=new Array(96,128,6,"c3a2a_w1i")
tabtext[i++]=new Array(96,128,6,"c3a2a_w1j")
tabtext[i++]=new Array(96,128,6,"c3a2a_w1k")
tabtext[i++]=new Array(96,128,6,"c3a2a_w1l")
tabtext[i++]=new Array(96,128,6,"c3a2a_w1m")
tabtext[i++]=new Array(96,128,6,"c3a2a_w2a")
tabtext[i++]=new Array(96,128,6,"c3a2a_w2b")
tabtext[i++]=new Array(96,128,6,"c3a2a_w2c")
tabtext[i++]=new Array(96,128,6,"c3a2a_w2d")
tabtext[i++]=new Array(96,128,6,"c3a2a_w2e")
tabtext[i++]=new Array(96,128,6,"c3a2a_w2f")
tabtext[i++]=new Array(96,256,6,"c3a2a_w3")
tabtext[i++]=new Array(64,64,6,"c3a2b_reac")
tabtext[i++]=new Array(128,128,6,"c3a2b_reac1b")
tabtext[i++]=new Array(128,128,6,"c3a2b_reac1c")
tabtext[i++]=new Array(128,128,6,"c3a2b_reac1d")
tabtext[i++]=new Array(128,128,6,"c3a2b_reac1e")
tabtext[i++]=new Array(128,256,6,"c3a2b_reac2")
tabtext[i++]=new Array(128,256,6,"c3a2b_reac2b")
tabtext[i++]=new Array(128,64,6,"c3a2b_reac2c")
tabtext[i++]=new Array(64,64,6,"c3a2b_reac2d")
tabtext[i++]=new Array(128,144,6,"c3a2b_reac2e1")
tabtext[i++]=new Array(128,144,6,"c3a2b_reac2e2")
tabtext[i++]=new Array(128,144,6,"c3a2b_reac2e3")
tabtext[i++]=new Array(128,144,6,"c3a2b_reac2e4")
tabtext[i++]=new Array(96,256,6,"c3a2b_reac3")
tabtext[i++]=new Array(96,256,6,"c3a2b_reac3b")
tabtext[i++]=new Array(96,256,6,"c3a2b_reac4")
tabtext[i++]=new Array(48,128,6,"c3a2sign52")
tabtext[i++]=new Array(48,128,6,"c3a2sign53")
tabtext[i++]=new Array(192,32,6,"c3a2_bth1")
tabtext[i++]=new Array(32,64,6,"c3a2_bth2a")
tabtext[i++]=new Array(32,64,6,"c3a2_bth2b")
tabtext[i++]=new Array(32,64,6,"c3a2_bth2c")
tabtext[i++]=new Array(64,64,6,"c3a2_ceil")
tabtext[i++]=new Array(48,64,6,"c3a2_light")
tabtext[i++]=new Array(80,144,6,"c3a2_light2")
tabtext[i++]=new Array(64,160,6,"c3a2_tnk4a")
tabtext[i++]=new Array(64,160,6,"c3a2_tnk4b")
tabtext[i++]=new Array(64,160,6,"c3a2_tnk4c")
tabtext[i++]=new Array(32,32,6,"ca1x_con")
tabtext[i++]=new Array(32,32,6,"ca1x_con2")
tabtext[i++]=new Array(128,96,6,"ca1x_sup1a")
tabtext[i++]=new Array(64,64,6,"ca1x_sup2")
tabtext[i++]=new Array(128,96,6,"ca1x_sup3")
tabtext[i++]=new Array(96,160,6,"ca1x_sup5")
tabtext[i++]=new Array(96,160,6,"ca1x_sup5b")
tabtext[i++]=new Array(80,160,6,"ca1x_sup5c")
tabtext[i++]=new Array(128,128,6,"ca1x_w2")
tabtext[i++]=new Array(32,32,6,"cardbox1")
tabtext[i++]=new Array(32,32,6,"cardbox2")
tabtext[i++]=new Array(32,32,6,"cardbox3")
tabtext[i++]=new Array(32,32,6,"cardboxtop2")
tabtext[i++]=new Array(128,16,6,"chromebar")
tabtext[i++]=new Array(64,64,6,"clock1")
tabtext[i++]=new Array(64,64,6,"clock2a")
tabtext[i++]=new Array(64,64,6,"clock3")
tabtext[i++]=new Array(48,96,6,"con1_bord02")
tabtext[i++]=new Array(48,96,6,"con1_bord03")
tabtext[i++]=new Array(48,96,6,"con1_bord04")
tabtext[i++]=new Array(64,128,6,"con1_wall01p")
tabtext[i++]=new Array(64,48,6,"crate01")
tabtext[i++]=new Array(64,64,6,"crate02")
tabtext[i++]=new Array(64,64,6,"crate02b")
tabtext[i++]=new Array(64,64,6,"crate03")
tabtext[i++]=new Array(64,48,6,"crate04")
tabtext[i++]=new Array(64,64,6,"crate05")
tabtext[i++]=new Array(64,64,6,"crate06")
tabtext[i++]=new Array(64,48,6,"crate07")
tabtext[i++]=new Array(48,48,6,"crate08")
tabtext[i++]=new Array(48,48,6,"crate08b")
tabtext[i++]=new Array(64,48,6,"crate09")
tabtext[i++]=new Array(32,32,6,"crate09b")
tabtext[i++]=new Array(64,48,6,"crate09c")
tabtext[i++]=new Array(96,128,6,"crate10")
tabtext[i++]=new Array(96,128,6,"crate11")
tabtext[i++]=new Array(96,128,6,"crate12")
tabtext[i++]=new Array(96,96,6,"crate13")
tabtext[i++]=new Array(64,48,6,"crate19")
tabtext[i++]=new Array(64,48,6,"crate20")
tabtext[i++]=new Array(48,48,6,"crate21")
tabtext[i++]=new Array(64,64,6,"crate22")
tabtext[i++]=new Array(48,48,6,"crate23")
tabtext[i++]=new Array(96,96,6,"crate24")
tabtext[i++]=new Array(64,64,6,"crate25")
tabtext[i++]=new Array(128,128,6,"crete1_wall01")
tabtext[i++]=new Array(128,128,6,"crete2_flr01")
tabtext[i++]=new Array(128,128,6,"crete2_flr02")
tabtext[i++]=new Array(128,128,6,"crete2_flr03")
tabtext[i++]=new Array(64,64,6,"crete2_flr03a")
tabtext[i++]=new Array(64,64,6,"crete2_flr03b")
tabtext[i++]=new Array(16,64,6,"crete2_flr03c")
tabtext[i++]=new Array(128,128,6,"crete2_wall01")
tabtext[i++]=new Array(128,128,6,"crete2_wall02")
tabtext[i++]=new Array(128,128,6,"crete2_wall03")
tabtext[i++]=new Array(64,64,6,"crete3_ceil01")
tabtext[i++]=new Array(64,64,6,"crete3_ceil02a")
tabtext[i++]=new Array(64,64,6,"crete3_ceil03")
tabtext[i++]=new Array(64,64,6,"crete3_ceil03c")
tabtext[i++]=new Array(80,80,6,"crete3_flr04")
tabtext[i++]=new Array(128,128,6,"crete3_flr05")
tabtext[i++]=new Array(128,64,6,"crete3_flr05b")
tabtext[i++]=new Array(128,128,6,"crete3_wall01")
tabtext[i++]=new Array(128,128,6,"crete3_wall01b")
tabtext[i++]=new Array(128,128,6,"crete3_wall02")
tabtext[i++]=new Array(128,32,6,"crete4b1")
tabtext[i++]=new Array(128,128,6,"crete4w3")
tabtext[i++]=new Array(160,80,6,"crete4_c1")
tabtext[i++]=new Array(128,128,6,"crete4_flr01")
tabtext[i++]=new Array(128,160,6,"crete4_flr02")
tabtext[i++]=new Array(64,80,6,"crete4_flr02d")
tabtext[i++]=new Array(128,128,6,"crete4_flr03")
tabtext[i++]=new Array(128,16,6,"crete4_stp01")
tabtext[i++]=new Array(128,32,6,"crete4_trd01")
tabtext[i++]=new Array(128,32,6,"crete4_trd02")
tabtext[i++]=new Array(128,32,6,"crete4_trd03")
tabtext[i++]=new Array(64,128,6,"crete4_wall01")
tabtext[i++]=new Array(128,128,6,"crete4_wall01b")
tabtext[i++]=new Array(128,128,6,"crete4_wall01c")
tabtext[i++]=new Array(64,64,6,"cretecrumble")
tabtext[i++]=new Array(64,64,6,"cretecrumble2")
tabtext[i++]=new Array(64,64,6,"crete_bord01")
tabtext[i++]=new Array(64,64,6,"crete_bord02")
tabtext[i++]=new Array(64,64,6,"crete_bord03")
tabtext[i++]=new Array(64,64,6,"crete_bord04")
tabtext[i++]=new Array(64,64,6,"drkmtlt_bord09")
tabtext[i++]=new Array(64,64,6,"drkmtlt_bord10")
tabtext[i++]=new Array(64,64,6,"drkmtlt_bord11")
tabtext[i++]=new Array(64,64,6,"drkmtlt_bord12")
tabtext[i++]=new Array(16,32,6,"drkmtlt_bord13")
tabtext[i++]=new Array(16,32,6,"drkmtlt_bord14")
tabtext[i++]=new Array(64,64,6,"drkmtlt_bord15")
tabtext[i++]=new Array(64,64,6,"drkmtlt_bord16")
tabtext[i++]=new Array(80,80,6,"drkmtlt_ceil01")
tabtext[i++]=new Array(80,80,6,"drkmtlt_flr01")
tabtext[i++]=new Array(80,80,6,"drkmtlt_wall07a")
tabtext[i++]=new Array(32,32,6,"elev1_flr")
tabtext[i++]=new Array(32,128,6,"fifties_bord03")
tabtext[i++]=new Array(128,32,6,"fifties_bord06")
tabtext[i++]=new Array(64,16,6,"fifties_brd10")
tabtext[i++]=new Array(64,16,6,"fifties_brd10b")
tabtext[i++]=new Array(48,48,6,"fifties_cch4")
tabtext[i++]=new Array(48,48,6,"fifties_cch4b")
tabtext[i++]=new Array(64,80,6,"fifties_ceil01")
tabtext[i++]=new Array(64,80,6,"fifties_ceil01a")
tabtext[i++]=new Array(64,80,6,"fifties_ceil01b")
tabtext[i++]=new Array(128,128,6,"fifties_ceil02")
tabtext[i++]=new Array(64,80,6,"fifties_ceil03")
tabtext[i++]=new Array(64,64,6,"fifties_ceil4")
tabtext[i++]=new Array(48,48,6,"fifties_ceil5")
tabtext[i++]=new Array(96,128,6,"fifties_cmp1a")
tabtext[i++]=new Array(64,128,6,"fifties_cmp1b")
tabtext[i++]=new Array(96,64,6,"fifties_cmp1c")
tabtext[i++]=new Array(96,128,6,"fifties_cmp2a")
tabtext[i++]=new Array(96,128,6,"fifties_cmp2a2")
tabtext[i++]=new Array(64,128,6,"fifties_cmp2b")
tabtext[i++]=new Array(96,128,6,"fifties_cmp2b2")
tabtext[i++]=new Array(96,64,6,"fifties_cmp2c")
tabtext[i++]=new Array(96,128,6,"fifties_cmp3a")
tabtext[i++]=new Array(96,128,6,"fifties_cmp3a2")
tabtext[i++]=new Array(64,128,6,"fifties_cmp3b")
tabtext[i++]=new Array(48,128,6,"fifties_cmp4e")
tabtext[i++]=new Array(96,96,6,"fifties_cmp5")
tabtext[i++]=new Array(96,128,6,"fifties_door01")
tabtext[i++]=new Array(64,96,6,"fifties_dr1")
tabtext[i++]=new Array(16,96,6,"fifties_dr1b")
tabtext[i++]=new Array(16,96,6,"fifties_dr1c")
tabtext[i++]=new Array(64,96,6,"fifties_dr1k")
tabtext[i++]=new Array(64,96,6,"fifties_dr2")
tabtext[i++]=new Array(80,96,6,"fifties_dr3a")
tabtext[i++]=new Array(80,96,6,"fifties_dr3d")
tabtext[i++]=new Array(16,64,6,"fifties_dr4a")
tabtext[i++]=new Array(16,64,6,"fifties_dr4b")
tabtext[i++]=new Array(80,96,6,"fifties_dr5")
tabtext[i++]=new Array(80,96,6,"fifties_dr5a")
tabtext[i++]=new Array(80,96,6,"fifties_dr5d")
tabtext[i++]=new Array(64,96,6,"fifties_dr6")
tabtext[i++]=new Array(64,96,6,"fifties_dr6a")
tabtext[i++]=new Array(64,96,6,"fifties_dr6a2")
tabtext[i++]=new Array(16,96,6,"fifties_dr6b")
tabtext[i++]=new Array(64,96,6,"fifties_dr8")
tabtext[i++]=new Array(64,96,6,"fifties_dr9")
tabtext[i++]=new Array(64,64,6,"fifties_flr01")
tabtext[i++]=new Array(64,64,6,"fifties_flr02")
tabtext[i++]=new Array(64,48,6,"fifties_flr02b")
tabtext[i++]=new Array(64,48,6,"fifties_flr02c")
tabtext[i++]=new Array(64,64,6,"fifties_flr03")
tabtext[i++]=new Array(64,64,6,"fifties_flr03b")
tabtext[i++]=new Array(64,64,6,"fifties_flr04")
tabtext[i++]=new Array(48,48,6,"fifties_flr5")
tabtext[i++]=new Array(64,16,6,"fifties_stp04")
tabtext[i++]=new Array(64,80,6,"fifties_tbl1")
tabtext[i++]=new Array(64,16,6,"fifties_trd01")
tabtext[i++]=new Array(64,16,6,"fifties_trd02")
tabtext[i++]=new Array(64,64,6,"fifties_w12")
tabtext[i++]=new Array(64,64,6,"fifties_w13")
tabtext[i++]=new Array(128,128,6,"fifties_wall02")
tabtext[i++]=new Array(128,128,6,"fifties_wall03")
tabtext[i++]=new Array(64,64,6,"fifties_wall06")
tabtext[i++]=new Array(64,64,6,"fifties_wall06b")
tabtext[i++]=new Array(32,32,6,"fifties_wall06d")
tabtext[i++]=new Array(128,128,6,"fifties_wall07")
tabtext[i++]=new Array(128,128,6,"fifties_wall08")
tabtext[i++]=new Array(64,64,6,"fifties_wall12")
tabtext[i++]=new Array(64,128,6,"fifties_wall12b")
tabtext[i++]=new Array(64,128,6,"fifties_wall12c")
tabtext[i++]=new Array(32,32,6,"fifties_wall12d")
tabtext[i++]=new Array(64,64,6,"fifties_wall13")
tabtext[i++]=new Array(64,128,6,"fifties_wall13b")
tabtext[i++]=new Array(64,128,6,"fifties_wall13c")
tabtext[i++]=new Array(64,64,6,"fifties_wall13d")
tabtext[i++]=new Array(128,128,6,"fifties_wall14")
tabtext[i++]=new Array(128,128,6,"fifties_wall14a")
tabtext[i++]=new Array(128,128,6,"fifties_wall14b")
tabtext[i++]=new Array(128,128,6,"fifties_wall14t")
tabtext[i++]=new Array(128,160,6,"fifties_wall14u")
tabtext[i++]=new Array(128,128,6,"fifties_wall14v")
tabtext[i++]=new Array(128,128,6,"fifties_wall14x")
tabtext[i++]=new Array(128,128,6,"fifties_wall14y")
tabtext[i++]=new Array(64,128,6,"fifties_wall6b")
tabtext[i++]=new Array(64,128,6,"fifties_wall6c")
tabtext[i++]=new Array(32,80,6,"fiftsfile3")
tabtext[i++]=new Array(32,80,6,"fiftsfile3b")
tabtext[i++]=new Array(64,96,6,"fities_dr02")
tabtext[i++]=new Array(64,96,6,"fities_dr03")
tabtext[i++]=new Array(192,64,6,"flatbed_bumper")
tabtext[i++]=new Array(128,128,6,"freezerc2")
tabtext[i++]=new Array(96,112,6,"freezerd2")
tabtext[i++]=new Array(160,128,6,"freezerpan3")
tabtext[i++]=new Array(96,128,6,"freezer_bx1")
tabtext[i++]=new Array(64,96,6,"freezer_bx2")
tabtext[i++]=new Array(64,32,6,"freezer_bx3")
tabtext[i++]=new Array(128,80,6,"freezer_bx4")
tabtext[i++]=new Array(80,96,6,"freezer_bx5")
tabtext[i++]=new Array(128,80,6,"freezer_bx6")
tabtext[i++]=new Array(128,96,6,"freezer_bx7")
tabtext[i++]=new Array(64,128,6,"freezer_bx8")
tabtext[i++]=new Array(32,32,6,"freezer_flr1")
tabtext[i++]=new Array(64,80,6,"freezer_pan2")
tabtext[i++]=new Array(96,64,6,"frostfloor")
tabtext[i++]=new Array(64,64,6,"frostgrate")
tabtext[i++]=new Array(64,128,6,"frostpanel")
tabtext[i++]=new Array(64,64,6,"frostsewceil")
tabtext[i++]=new Array(128,128,6,"frostslick")
tabtext[i++]=new Array(128,128,6,"frostslick2")
tabtext[i++]=new Array(128,64,6,"frostvat")
tabtext[i++]=new Array(128,128,6,"frostvat2")
tabtext[i++]=new Array(128,32,6,"generic001")
tabtext[i++]=new Array(32,32,6,"generic006")
tabtext[i++]=new Array(128,32,6,"generic007")
tabtext[i++]=new Array(128,32,6,"generic008")
tabtext[i++]=new Array(64,64,6,"generic009")
tabtext[i++]=new Array(64,64,6,"generic011")
tabtext[i++]=new Array(128,128,6,"generic012")
tabtext[i++]=new Array(32,32,6,"generic014h")
tabtext[i++]=new Array(64,64,6,"generic015")
tabtext[i++]=new Array(64,64,6,"generic015a")
tabtext[i++]=new Array(64,64,6,"generic015b")
tabtext[i++]=new Array(64,64,6,"generic015c")
tabtext[i++]=new Array(128,64,6,"generic015d")
tabtext[i++]=new Array(128,64,6,"generic015e")
tabtext[i++]=new Array(64,64,6,"generic015g")
tabtext[i++]=new Array(64,64,6,"generic015h")
tabtext[i++]=new Array(64,64,6,"generic015i")
tabtext[i++]=new Array(64,64,6,"generic015j")
tabtext[i++]=new Array(32,16,6,"generic015k")
tabtext[i++]=new Array(32,16,6,"generic015l")
tabtext[i++]=new Array(128,128,6,"generic015m")
tabtext[i++]=new Array(64,64,6,"generic015n")
tabtext[i++]=new Array(128,128,6,"generic015o")
tabtext[i++]=new Array(64,64,6,"generic015p")
tabtext[i++]=new Array(128,64,6,"generic015r")
tabtext[i++]=new Array(128,64,6,"generic015s")
tabtext[i++]=new Array(64,64,6,"generic015t")
tabtext[i++]=new Array(64,64,6,"generic015u")
tabtext[i++]=new Array(48,48,6,"generic015v")
tabtext[i++]=new Array(64,64,6,"generic015v2")
tabtext[i++]=new Array(48,48,6,"generic015v3")
tabtext[i++]=new Array(48,48,6,"generic015v4")
tabtext[i++]=new Array(48,48,6,"generic015v5")
tabtext[i++]=new Array(48,48,6,"generic015v6")
tabtext[i++]=new Array(32,32,6,"generic025")
tabtext[i++]=new Array(128,128,6,"generic028c")
tabtext[i++]=new Array(96,32,6,"generic029")
tabtext[i++]=new Array(96,32,6,"generic030")
tabtext[i++]=new Array(96,32,6,"generic031")
tabtext[i++]=new Array(128,32,6,"generic031b")
tabtext[i++]=new Array(32,32,6,"generic100a")
tabtext[i++]=new Array(96,128,6,"generic101")
tabtext[i++]=new Array(96,128,6,"generic101a")
tabtext[i++]=new Array(96,128,6,"generic101a2")
tabtext[i++]=new Array(160,160,6,"generic101b2")
tabtext[i++]=new Array(128,64,6,"generic101d")
tabtext[i++]=new Array(128,96,6,"generic101e")
tabtext[i++]=new Array(80,96,6,"generic102")
tabtext[i++]=new Array(32,96,6,"generic102b")
tabtext[i++]=new Array(48,48,6,"generic103")
tabtext[i++]=new Array(112,32,6,"generic103c")
tabtext[i++]=new Array(64,96,6,"generic107")
tabtext[i++]=new Array(48,96,6,"generic107a")
tabtext[i++]=new Array(64,48,6,"generic107b")
tabtext[i++]=new Array(80,48,6,"generic108")
tabtext[i++]=new Array(48,48,6,"generic108a")
tabtext[i++]=new Array(32,128,6,"generic109")
tabtext[i++]=new Array(64,16,6,"generic111b")
tabtext[i++]=new Array(16,48,6,"generic113")
tabtext[i++]=new Array(128,32,6,"generic115")
tabtext[i++]=new Array(128,32,6,"generic115b")
tabtext[i++]=new Array(80,80,6,"generic118")
tabtext[i++]=new Array(144,128,6,"generic121")
tabtext[i++]=new Array(16,128,6,"generic121b")
tabtext[i++]=new Array(32,32,6,"generic62")
tabtext[i++]=new Array(16,64,6,"generic64")
tabtext[i++]=new Array(16,64,6,"generic64b")
tabtext[i++]=new Array(64,64,6,"generic73a")
tabtext[i++]=new Array(128,64,6,"generic74")
tabtext[i++]=new Array(48,32,6,"generic76")
tabtext[i++]=new Array(128,128,6,"generic77")
tabtext[i++]=new Array(48,64,6,"generic80")
tabtext[i++]=new Array(48,64,6,"generic80b")
tabtext[i++]=new Array(16,32,6,"generic86")
tabtext[i++]=new Array(16,32,6,"generic86d")
tabtext[i++]=new Array(64,96,6,"generic87a")
tabtext[i++]=new Array(48,96,6,"generic87b")
tabtext[i++]=new Array(64,64,6,"generic87c")
tabtext[i++]=new Array(128,128,6,"generic95")
tabtext[i++]=new Array(64,96,6,"generic96")
tabtext[i++]=new Array(64,80,6,"generic98")
tabtext[i++]=new Array(32,80,6,"generic98a")
tabtext[i++]=new Array(32,80,6,"generic98b")
tabtext[i++]=new Array(64,32,6,"generic98c")
tabtext[i++]=new Array(64,80,6,"generic98d")
tabtext[i++]=new Array(64,80,6,"generic98e")
tabtext[i++]=new Array(64,80,6,"generic98f")
tabtext[i++]=new Array(64,80,6,"generic98g")
tabtext[i++]=new Array(96,64,6,"generic_109")
tabtext[i++]=new Array(96,160,6,"generic_110b")
tabtext[i++]=new Array(192,144,6,"generic_111c")
tabtext[i++]=new Array(192,144,6,"generic_111d")
tabtext[i++]=new Array(64,112,6,"generic_112a")
tabtext[i++]=new Array(64,112,6,"generic_112b")
tabtext[i++]=new Array(64,112,6,"generic_113")
tabtext[i++]=new Array(16,112,6,"generic_113a")
tabtext[i++]=new Array(64,112,6,"generic_113c")
tabtext[i++]=new Array(64,64,6,"generic_114")
tabtext[i++]=new Array(128,128,6,"generic_92")
tabtext[i++]=new Array(32,128,6,"genlocker")
tabtext[i++]=new Array(64,96,6,"gen_vend1")
tabtext[i++]=new Array(48,96,6,"gen_vend1a")
tabtext[i++]=new Array(64,48,6,"gen_vend1b")
tabtext[i++]=new Array(128,128,6,"glassblue1")
tabtext[i++]=new Array(128,128,6,"glassblue2")
tabtext[i++]=new Array(128,128,6,"glassgreen")
tabtext[i++]=new Array(128,128,6,"glass_bright")
tabtext[i++]=new Array(128,128,6,"glass_dark")
tabtext[i++]=new Array(128,128,6,"glass_med")
tabtext[i++]=new Array(240,112,6,"introdr1a")
tabtext[i++]=new Array(32,32,6,"introdr1e")
tabtext[i++]=new Array(96,96,6,"lab10_dr1a")
tabtext[i++]=new Array(32,96,6,"lab10_dr1b")
tabtext[i++]=new Array(64,16,6,"lab10_dr1c")
tabtext[i++]=new Array(80,16,6,"lab10_tnk2")
tabtext[i++]=new Array(80,16,6,"lab10_tnk2b")
tabtext[i++]=new Array(64,48,6,"lab1_acs")
tabtext[i++]=new Array(16,64,6,"lab1_b4")
tabtext[i++]=new Array(128,128,6,"lab1_bluxc1")
tabtext[i++]=new Array(80,80,6,"lab1_bluxflr1")
tabtext[i++]=new Array(80,80,6,"lab1_bluxflr1b")
tabtext[i++]=new Array(32,48,6,"lab1_brd1")
tabtext[i++]=new Array(128,32,6,"lab1_brd10")
tabtext[i++]=new Array(48,32,6,"lab1_brd3")
tabtext[i++]=new Array(48,16,6,"lab1_brd3b")
tabtext[i++]=new Array(96,32,6,"lab1_brd3c")
tabtext[i++]=new Array(96,32,6,"lab1_brd3d")
tabtext[i++]=new Array(96,32,6,"lab1_brd3e")
tabtext[i++]=new Array(96,32,6,"lab1_brd3fy")
tabtext[i++]=new Array(96,32,6,"lab1_brd3g")
tabtext[i++]=new Array(32,64,6,"lab1_brd4")
tabtext[i++]=new Array(64,32,6,"lab1_brd4b")
tabtext[i++]=new Array(64,16,6,"lab1_brd8")
tabtext[i++]=new Array(64,64,6,"lab1_c4003")
tabtext[i++]=new Array(64,64,6,"lab1_c4a001")
tabtext[i++]=new Array(64,64,6,"lab1_c4b002")
tabtext[i++]=new Array(64,64,6,"lab1_c4d2")
tabtext[i++]=new Array(48,128,6,"lab1_comp10f")
tabtext[i++]=new Array(64,32,6,"lab1_comp3c")
tabtext[i++]=new Array(64,32,6,"lab1_comp3d")
tabtext[i++]=new Array(64,32,6,"lab1_comp3e")
tabtext[i++]=new Array(32,64,6,"lab1_comp4")
tabtext[i++]=new Array(32,64,6,"lab1_comp5")
tabtext[i++]=new Array(96,128,6,"lab1_comp7")
tabtext[i++]=new Array(48,128,6,"lab1_comp7b")
tabtext[i++]=new Array(96,128,6,"lab1_comp8")
tabtext[i++]=new Array(48,128,6,"lab1_comp8b")
tabtext[i++]=new Array(48,128,6,"lab1_comp9d")
tabtext[i++]=new Array(48,128,6,"lab1_comp9e")
tabtext[i++]=new Array(48,128,6,"lab1_comp9e2")
tabtext[i++]=new Array(32,32,6,"lab1_compx")
tabtext[i++]=new Array(128,128,6,"lab1_door01")
tabtext[i++]=new Array(96,96,6,"lab1_door1")
tabtext[i++]=new Array(96,96,6,"lab1_door1b")
tabtext[i++]=new Array(160,128,6,"lab1_door2")
tabtext[i++]=new Array(160,128,6,"lab1_door2a")
tabtext[i++]=new Array(160,128,6,"lab1_door2b")
tabtext[i++]=new Array(64,96,6,"lab1_door7")
tabtext[i++]=new Array(96,96,6,"lab1_dr4a")
tabtext[i++]=new Array(96,96,6,"lab1_dr4b")
tabtext[i++]=new Array(96,96,6,"lab1_dr4c")
tabtext[i++]=new Array(96,96,6,"lab1_dr4d")
tabtext[i++]=new Array(64,96,6,"lab1_floor2")
tabtext[i++]=new Array(64,96,6,"lab1_floor2a")
tabtext[i++]=new Array(64,96,6,"lab1_floor2b")
tabtext[i++]=new Array(64,96,6,"lab1_floor4")
tabtext[i++]=new Array(64,64,6,"lab1_floor5")
tabtext[i++]=new Array(64,64,6,"lab1_floor6")
tabtext[i++]=new Array(128,64,6,"lab1_flr10")
tabtext[i++]=new Array(64,64,6,"lab1_flr3")
tabtext[i++]=new Array(128,128,6,"lab1_flr4")
tabtext[i++]=new Array(96,96,6,"lab1_flr4b")
tabtext[i++]=new Array(128,128,6,"lab1_flr4d")
tabtext[i++]=new Array(32,48,6,"lab1_flr5b")
tabtext[i++]=new Array(32,48,6,"lab1_flr5c")
tabtext[i++]=new Array(32,48,6,"lab1_flr5d")
tabtext[i++]=new Array(32,48,6,"lab1_flr6b")
tabtext[i++]=new Array(32,48,6,"lab1_flr6c")
tabtext[i++]=new Array(16,48,6,"lab1_flr6d")
tabtext[i++]=new Array(128,128,6,"lab1_flr7a")
tabtext[i++]=new Array(128,128,6,"lab1_flr7b")
tabtext[i++]=new Array(64,128,6,"lab1_gdpnl5")
tabtext[i++]=new Array(64,128,6,"lab1_gdpnl5a")
tabtext[i++]=new Array(64,128,6,"lab1_gdpnl5b")
tabtext[i++]=new Array(64,128,6,"lab1_gdpnl5c")
tabtext[i++]=new Array(32,32,6,"lab1_glu3")
tabtext[i++]=new Array(32,32,6,"lab1_glu3b")
tabtext[i++]=new Array(32,32,6,"lab1_glu3c")
tabtext[i++]=new Array(128,128,6,"lab1_map1")
tabtext[i++]=new Array(128,128,6,"lab1_map2")
tabtext[i++]=new Array(96,128,6,"lab1_map3")
tabtext[i++]=new Array(96,128,6,"lab1_panel1")
tabtext[i++]=new Array(32,128,6,"lab1_panel1c")
tabtext[i++]=new Array(32,64,6,"lab1_panel1d")
tabtext[i++]=new Array(96,128,6,"lab1_panel2")
tabtext[i++]=new Array(96,128,6,"lab1_panela")
tabtext[i++]=new Array(96,128,6,"lab1_panelb")
tabtext[i++]=new Array(96,128,6,"lab1_panelc")
tabtext[i++]=new Array(96,128,6,"lab1_paneld")
tabtext[i++]=new Array(96,128,6,"lab1_panele")
tabtext[i++]=new Array(192,128,6,"lab1_panelf")
tabtext[i++]=new Array(192,128,6,"lab1_panelg")
tabtext[i++]=new Array(80,48,6,"lab1_resac")
tabtext[i++]=new Array(128,32,6,"lab1_reslabb")
tabtext[i++]=new Array(64,128,6,"lab1_slot7")
tabtext[i++]=new Array(64,16,6,"lab1_stair1a")
tabtext[i++]=new Array(64,16,6,"lab1_stair1b")
tabtext[i++]=new Array(64,16,6,"lab1_stair2a")
tabtext[i++]=new Array(64,16,6,"lab1_stair2b")
tabtext[i++]=new Array(96,96,6,"lab1_s_fl3")
tabtext[i++]=new Array(96,96,6,"lab1_s_fl3b")
tabtext[i++]=new Array(16,96,6,"lab1_trim1")
tabtext[i++]=new Array(16,96,6,"lab1_trim3")
tabtext[i++]=new Array(16,96,6,"lab1_trim4")
tabtext[i++]=new Array(96,128,6,"lab1_w1")
tabtext[i++]=new Array(64,96,6,"lab1_w10")
tabtext[i++]=new Array(80,128,6,"lab1_w10b")
tabtext[i++]=new Array(96,128,6,"lab1_w1a")
tabtext[i++]=new Array(96,128,6,"lab1_w1c")
tabtext[i++]=new Array(96,128,6,"lab1_w1e")
tabtext[i++]=new Array(96,128,6,"lab1_w1h")
tabtext[i++]=new Array(96,128,6,"lab1_w2a")
tabtext[i++]=new Array(96,128,6,"lab1_w3")
tabtext[i++]=new Array(96,128,6,"lab1_w4")
tabtext[i++]=new Array(96,128,6,"lab1_w4b")
tabtext[i++]=new Array(128,128,6,"lab1_w6")
tabtext[i++]=new Array(128,128,6,"lab1_w6a")
tabtext[i++]=new Array(64,64,6,"lab1_w6flr1")
tabtext[i++]=new Array(64,64,6,"lab1_w6flr1b")
tabtext[i++]=new Array(128,128,6,"lab1_w7a")
tabtext[i++]=new Array(64,64,6,"lab1_w7flr1")
tabtext[i++]=new Array(64,64,6,"lab1_w7flr1b")
tabtext[i++]=new Array(128,128,6,"lab1_w8a2")
tabtext[i++]=new Array(80,80,6,"lab1_w8ceil1b")
tabtext[i++]=new Array(64,64,6,"lab1_w8flr1")
tabtext[i++]=new Array(64,64,6,"lab1_w8flr1b")
tabtext[i++]=new Array(80,80,6,"lab1_w8flr1c")
tabtext[i++]=new Array(64,64,6,"lab1_w8flr1d")
tabtext[i++]=new Array(128,128,6,"lab1_w8n")
tabtext[i++]=new Array(128,128,6,"lab1_w8o")
tabtext[i++]=new Array(128,128,6,"lab2_w3a2")
tabtext[i++]=new Array(160,128,6,"lab2_w4")
tabtext[i++]=new Array(160,128,6,"lab2_w4a1")
tabtext[i++]=new Array(128,128,6,"lab2_w4a2")
tabtext[i++]=new Array(128,128,6,"lab2_w4a3")
tabtext[i++]=new Array(128,128,6,"lab2_w6b")
tabtext[i++]=new Array(64,16,6,"lab3_brd1")
tabtext[i++]=new Array(64,16,6,"lab3_brd2")
tabtext[i++]=new Array(128,16,6,"lab3_brd3a")
tabtext[i++]=new Array(128,16,6,"lab3_brd3b")
tabtext[i++]=new Array(128,16,6,"lab3_brd3c")
tabtext[i++]=new Array(32,128,6,"lab3_brd4a")
tabtext[i++]=new Array(32,128,6,"lab3_brd4b")
tabtext[i++]=new Array(128,16,6,"lab3_brd5")
tabtext[i++]=new Array(128,128,6,"lab3_c1")
tabtext[i++]=new Array(128,128,6,"lab3_c1b")
tabtext[i++]=new Array(96,96,6,"lab3_c3")
tabtext[i++]=new Array(64,64,6,"lab3_c4")
tabtext[i++]=new Array(64,64,6,"lab3_flr2a")
tabtext[i++]=new Array(64,64,6,"lab3_flr2b")
tabtext[i++]=new Array(128,128,6,"lab3_w1d")
tabtext[i++]=new Array(128,128,6,"lab3_w1e")
tabtext[i++]=new Array(128,128,6,"lab3_w5")
tabtext[i++]=new Array(128,128,6,"lab3_w6a")
tabtext[i++]=new Array(16,128,6,"lab3_w6brd")
tabtext[i++]=new Array(128,128,6,"lab3_w7")
tabtext[i++]=new Array(64,64,6,"lab5_c2")
tabtext[i++]=new Array(64,64,6,"lab5_c2b")
tabtext[i++]=new Array(64,64,6,"lab5_c2c")
tabtext[i++]=new Array(128,64,6,"lab5_c2d")
tabtext[i++]=new Array(128,160,6,"lab5_w1a")
tabtext[i++]=new Array(128,160,6,"lab5_w1b")
tabtext[i++]=new Array(128,160,6,"lab5_w1d")
tabtext[i++]=new Array(128,160,6,"lab5_w1e")
tabtext[i++]=new Array(128,160,6,"lab5_w1f")
tabtext[i++]=new Array(128,160,6,"lab5_w1g")
tabtext[i++]=new Array(128,160,6,"lab5_w1h")
tabtext[i++]=new Array(128,160,6,"lab5_w2a")
tabtext[i++]=new Array(128,160,6,"lab5_w2b")
tabtext[i++]=new Array(128,128,6,"lab5_w3")
tabtext[i++]=new Array(128,128,6,"lab5_w3b")
tabtext[i++]=new Array(64,64,6,"litepanel1")
tabtext[i++]=new Array(64,32,6,"medkitedge1")
tabtext[i++]=new Array(64,64,6,"metal_bord01")
tabtext[i++]=new Array(64,64,6,"metal_bord021")
tabtext[i++]=new Array(16,64,6,"metal_bord03")
tabtext[i++]=new Array(64,16,6,"metal_bord05")
tabtext[i++]=new Array(64,64,6,"metal_bord06")
tabtext[i++]=new Array(16,96,6,"metal_bord07")
tabtext[i++]=new Array(32,32,6,"metal_bord07c")
tabtext[i++]=new Array(16,64,6,"metal_bord08")
tabtext[i++]=new Array(64,64,6,"metal_wall01b")
tabtext[i++]=new Array(96,128,6,"metal_wall04")
tabtext[i++]=new Array(64,64,6,"out_box2")
tabtext[i++]=new Array(48,64,6,"out_box2b")
tabtext[i++]=new Array(64,64,6,"out_box2c")
tabtext[i++]=new Array(48,32,6,"out_box2d")
tabtext[i++]=new Array(80,64,6,"out_boxa")
tabtext[i++]=new Array(48,64,6,"out_boxb")
tabtext[i++]=new Array(80,64,6,"out_boxc")
tabtext[i++]=new Array(80,64,6,"out_boxd")
tabtext[i++]=new Array(160,144,6,"out_c1")
tabtext[i++]=new Array(32,64,6,"out_cac1")
tabtext[i++]=new Array(96,96,6,"out_con")
tabtext[i++]=new Array(128,128,6,"out_dirt1")
tabtext[i++]=new Array(128,128,6,"out_galv1")
tabtext[i++]=new Array(96,96,6,"out_gravel")
tabtext[i++]=new Array(160,160,6,"out_grnd1")
tabtext[i++]=new Array(256,128,6,"out_grnd2")
tabtext[i++]=new Array(128,128,6,"out_hcw1a")
tabtext[i++]=new Array(128,128,6,"out_hcw2a")
tabtext[i++]=new Array(128,128,6,"out_hcw3b")
tabtext[i++]=new Array(128,128,6,"out_hcw4b")
tabtext[i++]=new Array(128,128,6,"out_mud1")
tabtext[i++]=new Array(128,128,6,"out_pav3")
tabtext[i++]=new Array(128,128,6,"out_pave1")
tabtext[i++]=new Array(128,128,6,"out_pave2")
tabtext[i++]=new Array(128,128,6,"out_qunst11")
tabtext[i++]=new Array(80,80,6,"out_rib")
tabtext[i++]=new Array(160,160,6,"out_rk3")
tabtext[i++]=new Array(64,64,6,"out_roof1")
tabtext[i++]=new Array(64,64,6,"out_roof1a")
tabtext[i++]=new Array(128,64,6,"out_roof1b")
tabtext[i++]=new Array(64,64,6,"out_roof2")
tabtext[i++]=new Array(64,64,6,"out_roof2a")
tabtext[i++]=new Array(128,64,6,"out_roof2b")
tabtext[i++]=new Array(64,64,6,"out_roof3")
tabtext[i++]=new Array(64,64,6,"out_roof3a")
tabtext[i++]=new Array(128,64,6,"out_roof3b")
tabtext[i++]=new Array(64,64,6,"out_roof4")
tabtext[i++]=new Array(96,64,6,"out_snbag")
tabtext[i++]=new Array(96,64,6,"out_snbag2")
tabtext[i++]=new Array(32,64,6,"out_snbagb")
tabtext[i++]=new Array(96,64,6,"out_snbagc")
tabtext[i++]=new Array(128,128,6,"out_snd1")
tabtext[i++]=new Array(128,128,6,"out_snd2")
tabtext[i++]=new Array(128,128,6,"out_snd2b")
tabtext[i++]=new Array(128,128,6,"out_snd2c")
tabtext[i++]=new Array(64,64,6,"out_sndbag4")
tabtext[i++]=new Array(96,64,6,"out_sndbg5")
tabtext[i++]=new Array(64,96,6,"out_targt")
tabtext[i++]=new Array(64,96,6,"out_targt2")
tabtext[i++]=new Array(32,48,6,"out_tnk1")
tabtext[i++]=new Array(128,80,6,"out_tnt1")
tabtext[i++]=new Array(128,80,6,"out_tnt1b")
tabtext[i++]=new Array(128,80,6,"out_tnt1c")
tabtext[i++]=new Array(128,80,6,"out_tnt2")
tabtext[i++]=new Array(128,80,6,"out_tnt3")
tabtext[i++]=new Array(128,80,6,"out_tnt3b")
tabtext[i++]=new Array(128,128,6,"out_vnt")
tabtext[i++]=new Array(128,128,6,"out_w1a")
tabtext[i++]=new Array(128,128,6,"out_w1b")
tabtext[i++]=new Array(128,128,6,"out_w1c")
tabtext[i++]=new Array(64,96,6,"out_w1dr1")
tabtext[i++]=new Array(96,96,6,"out_w2")
tabtext[i++]=new Array(128,96,6,"out_w3")
tabtext[i++]=new Array(128,96,6,"out_w4")
tabtext[i++]=new Array(128,96,6,"out_w4b")
tabtext[i++]=new Array(256,160,6,"out_w5")
tabtext[i++]=new Array(144,144,6,"out_w6")
tabtext[i++]=new Array(144,144,6,"out_w6a")
tabtext[i++]=new Array(144,144,6,"out_w6b")
tabtext[i++]=new Array(128,96,6,"out_w6d")
tabtext[i++]=new Array(64,96,6,"out_w8dr1")
tabtext[i++]=new Array(64,64,6,"out_wall10")
tabtext[i++]=new Array(96,128,6,"out_wall1a")
tabtext[i++]=new Array(96,128,6,"out_wall1b")
tabtext[i++]=new Array(96,128,6,"out_wall1c")
tabtext[i++]=new Array(96,128,6,"out_wall2")
tabtext[i++]=new Array(96,128,6,"out_wall2a")
tabtext[i++]=new Array(16,96,6,"out_wall2b")
tabtext[i++]=new Array(16,96,6,"out_wall2c")
tabtext[i++]=new Array(96,128,6,"out_wall3a")
tabtext[i++]=new Array(96,128,6,"out_wall3b")
tabtext[i++]=new Array(96,128,6,"out_wall3c")
tabtext[i++]=new Array(32,32,6,"out_wall3d")
tabtext[i++]=new Array(96,64,6,"out_wall4a")
tabtext[i++]=new Array(96,64,6,"out_wall4b")
tabtext[i++]=new Array(64,64,6,"out_wall5")
tabtext[i++]=new Array(96,128,6,"out_wall5a")
tabtext[i++]=new Array(96,128,6,"out_wall5b")
tabtext[i++]=new Array(128,144,6,"out_wall6")
tabtext[i++]=new Array(128,144,6,"out_wall6c")
tabtext[i++]=new Array(128,128,6,"out_wall6d")
tabtext[i++]=new Array(128,128,6,"out_wall6e")
tabtext[i++]=new Array(96,128,6,"out_wall7")
tabtext[i++]=new Array(96,128,6,"out_wall7a")
tabtext[i++]=new Array(128,160,6,"out_wall8")
tabtext[i++]=new Array(64,96,6,"panellite1")
tabtext[i++]=new Array(128,80,6,"picture12")
tabtext[i++]=new Array(80,96,6,"picture6")
tabtext[i++]=new Array(160,192,6,"picture7")
tabtext[i++]=new Array(128,80,6,"picture8")
tabtext[i++]=new Array(96,96,6,"picture9")
tabtext[i++]=new Array(96,32,6,"pillarheadside")
tabtext[i++]=new Array(80,64,6,"pillarside")
tabtext[i++]=new Array(96,64,6,"pillartop")
tabtext[i++]=new Array(64,96,6,"pinup06")
tabtext[i++]=new Array(128,176,6,"pinupxena1")
tabtext[i++]=new Array(144,192,6,"pinupxena4")
tabtext[i++]=new Array(192,128,6,"poster1")
tabtext[i++]=new Array(160,160,6,"poster10")
tabtext[i++]=new Array(64,96,6,"poster11")
tabtext[i++]=new Array(112,64,6,"poster12")
tabtext[i++]=new Array(96,64,6,"poster13")
tabtext[i++]=new Array(96,64,6,"poster14")
tabtext[i++]=new Array(96,64,6,"poster15")
tabtext[i++]=new Array(64,96,6,"poster16")
tabtext[i++]=new Array(64,96,6,"poster17")
tabtext[i++]=new Array(96,64,6,"poster18")
tabtext[i++]=new Array(144,128,6,"poster19")
tabtext[i++]=new Array(192,144,6,"poster2")
tabtext[i++]=new Array(128,192,6,"poster8")
tabtext[i++]=new Array(144,96,6,"poster9")
tabtext[i++]=new Array(128,16,6,"silo2_brd1a")
tabtext[i++]=new Array(16,128,6,"silo2_brd1b")
tabtext[i++]=new Array(128,128,6,"silo2_c1")
tabtext[i++]=new Array(128,128,6,"silo2_c1b")
tabtext[i++]=new Array(64,64,6,"silo2_c1c")
tabtext[i++]=new Array(160,160,6,"silo2_c2")
tabtext[i++]=new Array(192,192,6,"silo2_cor")
tabtext[i++]=new Array(128,144,6,"silo2_cor2")
tabtext[i++]=new Array(128,128,6,"silo2_p2")
tabtext[i++]=new Array(128,128,6,"silo2_w1")
tabtext[i++]=new Array(128,128,6,"silo2_w1a")
tabtext[i++]=new Array(16,160,6,"silo2_w3brd")
tabtext[i++]=new Array(128,208,6,"silo2_wall1")
tabtext[i++]=new Array(128,128,6,"silo2_wall2a")
tabtext[i++]=new Array(208,160,6,"silo2_wet1")
tabtext[i++]=new Array(208,160,6,"silo2_wet1b")
tabtext[i++]=new Array(208,160,6,"silo2_wet3")
tabtext[i++]=new Array(208,160,6,"silo2_wet4")
tabtext[i++]=new Array(160,160,6,"silo2_wet4b")
tabtext[i++]=new Array(128,128,6,"silo2_wet4c")
tabtext[i++]=new Array(160,160,6,"silo2_wet4d")
tabtext[i++]=new Array(64,48,6,"silo2_wet5")
tabtext[i++]=new Array(160,160,6,"silo2_wet6")
tabtext[i++]=new Array(192,128,6,"silo2_wetdr")
tabtext[i++]=new Array(64,96,6,"skkylightdim")
tabtext[i++]=new Array(64,96,6,"skkylite")
tabtext[i++]=new Array(64,96,6,"skkylitedawn")
tabtext[i++]=new Array(128,128,6,"stain_flr02")
tabtext[i++]=new Array(128,128,6,"stain_flr03b")
tabtext[i++]=new Array(128,128,6,"stain_wall01")
tabtext[i++]=new Array(128,128,6,"stain_wall05")
tabtext[i++]=new Array(128,128,6,"stain_wall06")
tabtext[i++]=new Array(80,128,6,"steel")
tabtext[i++]=new Array(32,32,6,"stripes1")
tabtext[i++]=new Array(32,32,6,"stripes2")
tabtext[i++]=new Array(32,32,6,"stripes3")
tabtext[i++]=new Array(32,32,6,"stripes4")
tabtext[i++]=new Array(32,32,6,"stripes5")
tabtext[i++]=new Array(272,128,6,"subway_ceiling")
tabtext[i++]=new Array(128,128,6,"sunbeam")
tabtext[i++]=new Array(64,112,6,"table")
tabtext[i++]=new Array(64,112,6,"table2")
tabtext[i++]=new Array(128,192,6,"tnnl_7d")
tabtext[i++]=new Array(128,128,6,"tnnl_7f")
tabtext[i++]=new Array(16,128,6,"tnnl_brd1")
tabtext[i++]=new Array(128,16,6,"tnnl_brd1b")
tabtext[i++]=new Array(128,128,6,"tnnl_c1")
tabtext[i++]=new Array(128,128,6,"tnnl_c12")
tabtext[i++]=new Array(128,128,6,"tnnl_c1b2")
tabtext[i++]=new Array(128,128,6,"tnnl_c1b3")
tabtext[i++]=new Array(128,128,6,"tnnl_c3b")
tabtext[i++]=new Array(128,128,6,"tnnl_c3c")
tabtext[i++]=new Array(128,128,6,"tnnl_c3d")
tabtext[i++]=new Array(64,128,6,"tnnl_c4")
tabtext[i++]=new Array(128,128,6,"tnnl_crt1")
tabtext[i++]=new Array(128,128,6,"tnnl_crt1b")
tabtext[i++]=new Array(128,128,6,"tnnl_flr12")
tabtext[i++]=new Array(128,128,6,"tnnl_flr4")
tabtext[i++]=new Array(128,128,6,"tnnl_flr4b")
tabtext[i++]=new Array(128,128,6,"tnnl_flr4c")
tabtext[i++]=new Array(128,128,6,"tnnl_flr7")
tabtext[i++]=new Array(128,128,6,"tnnl_flr7d")
tabtext[i++]=new Array(128,160,6,"tnnl_flr8")
tabtext[i++]=new Array(256,160,6,"tnnl_map")
tabtext[i++]=new Array(128,128,6,"tnnl_ooz")
tabtext[i++]=new Array(96,80,6,"tnnl_plt2b")
tabtext[i++]=new Array(96,80,6,"tnnl_plt2c")
tabtext[i++]=new Array(128,128,6,"tnnl_rck1")
tabtext[i++]=new Array(128,128,6,"tnnl_swr1")
tabtext[i++]=new Array(128,128,6,"tnnl_swr2")
tabtext[i++]=new Array(128,128,6,"tnnl_swrc2")
tabtext[i++]=new Array(128,128,6,"tnnl_w12")
tabtext[i++]=new Array(128,128,6,"tnnl_w12b")
tabtext[i++]=new Array(128,128,6,"tnnl_w12c2")
tabtext[i++]=new Array(256,128,6,"tnnl_w2c")
tabtext[i++]=new Array(128,128,6,"tnnl_w3")
tabtext[i++]=new Array(128,128,6,"tnnl_w4")
tabtext[i++]=new Array(128,128,6,"tnnl_w4a")
tabtext[i++]=new Array(128,128,6,"tnnl_w4b")
tabtext[i++]=new Array(128,128,6,"tnnl_w4b4")
tabtext[i++]=new Array(32,144,6,"tnnl_w5")
tabtext[i++]=new Array(160,128,6,"tnnl_w5a")
tabtext[i++]=new Array(160,128,6,"tnnl_w5b")
tabtext[i++]=new Array(160,128,6,"tnnl_w5c")
tabtext[i++]=new Array(160,128,6,"tnnl_w5d")
tabtext[i++]=new Array(160,128,6,"tnnl_w5e")
tabtext[i++]=new Array(160,128,6,"tnnl_w5e2")
tabtext[i++]=new Array(160,128,6,"tnnl_w5e3")
tabtext[i++]=new Array(160,128,6,"tnnl_w5f2")
tabtext[i++]=new Array(160,128,6,"tnnl_w5f3")
tabtext[i++]=new Array(160,128,6,"tnnl_w5g")
tabtext[i++]=new Array(128,128,6,"tnnl_w8")
tabtext[i++]=new Array(80,96,6,"trk_bed")
tabtext[i++]=new Array(48,256,6,"trrm_pan1")
tabtext[i++]=new Array(128,128,6,"trrm_pan2")
tabtext[i++]=new Array(128,128,6,"trrm_pan3")
tabtext[i++]=new Array(128,144,6,"trrm_pan4")
tabtext[i++]=new Array(128,128,6,"trrm_pan5")
tabtext[i++]=new Array(64,64,6,"trrm_pan6")
tabtext[i++]=new Array(128,128,6,"trrm_pan7")
tabtext[i++]=new Array(128,64,6,"trrm_pan8")
tabtext[i++]=new Array(128,32,6,"trrm_wood")
tabtext[i++]=new Array(144,32,6,"trrm_wood2")
tabtext[i++]=new Array(160,96,6,"ventgraph")
tabtext[i++]=new Array(64,64,6,"water4b")
tabtext[i++]=new Array(64,128,6,"wetcrete")
tabtext[i++]=new Array(128,16,6,"wet_bord01")
tabtext[i++]=new Array(128,16,6,"wet_bord02")
tabtext[i++]=new Array(64,128,6,"wet_ceil01")
tabtext[i++]=new Array(48,48,6,"xcrate10a")
tabtext[i++]=new Array(80,48,6,"xcrate10b")
tabtext[i++]=new Array(80,48,6,"xcrate10c")
tabtext[i++]=new Array(80,48,6,"xcrate10d")
tabtext[i++]=new Array(80,48,6,"xcrate10e")
tabtext[i++]=new Array(64,48,6,"xcrate11a")
tabtext[i++]=new Array(64,64,6,"xcrate11b")
tabtext[i++]=new Array(64,64,6,"xcrate11c")
tabtext[i++]=new Array(64,48,6,"xcrate11d")
tabtext[i++]=new Array(64,48,6,"xcrate11e")
tabtext[i++]=new Array(96,64,6,"xcrate12a")
tabtext[i++]=new Array(96,96,6,"xcrate12b")
tabtext[i++]=new Array(80,64,6,"xcrate4a")
tabtext[i++]=new Array(80,80,6,"xcrate4b")
tabtext[i++]=new Array(96,64,6,"xcrate5a")
tabtext[i++]=new Array(96,96,6,"xcrate5b")
tabtext[i++]=new Array(96,80,6,"xcrate7a")
tabtext[i++]=new Array(64,80,6,"xcrate7b")
tabtext[i++]=new Array(96,64,6,"xcrate7c")
tabtext[i++]=new Array(64,48,6,"xcrate8")
tabtext[i++]=new Array(64,48,6,"xcrate8b")
tabtext[i++]=new Array(64,64,6,"xcrate8c")
tabtext[i++]=new Array(48,48,6,"xcrate9a")
tabtext[i++]=new Array(80,48,6,"xcrate9b")
tabtext[i++]=new Array(80,48,6,"xcrate9c")
tabtext[i++]=new Array(80,48,6,"xcrate9d")
tabtext[i++]=new Array(128,64,6,"~c2a4w1b")
tabtext[i++]=new Array(16,64,6,"~generic87")
tabtext[i++]=new Array(64,16,6,"~generic88")
tabtext[i++]=new Array(96,128,6,"~lab1_cmp")
tabtext[i++]=new Array(64,32,6,"~lab1_comp1")
tabtext[i++]=new Array(64,32,6,"~lab1_comp2")
tabtext[i++]=new Array(64,32,6,"~lab1_comp3")
tabtext[i++]=new Array(64,32,6,"~lab1_comp3a")
tabtext[i++]=new Array(64,32,6,"~lab1_comp3b")
tabtext[i++]=new Array(64,32,6,"~lab1_comp3c")
tabtext[i++]=new Array(64,32,6,"~lab1_comp3d")
tabtext[i++]=new Array(64,32,6,"~lab1_comp3e")
tabtext[i++]=new Array(32,64,6,"~lab1_comp4")
tabtext[i++]=new Array(96,128,6,"~lab1_comp7")
tabtext[i++]=new Array(48,128,6,"~lab1_comp7b")
tabtext[i++]=new Array(96,128,6,"~lab1_comp8")
tabtext[i++]=new Array(48,128,6,"~lab1_comp8b")
tabtext[i++]=new Array(64,16,6,"~light3a")
tabtext[i++]=new Array(64,16,6,"~light3b")
tabtext[i++]=new Array(64,16,6,"~light3c")
tabtext[i++]=new Array(64,16,6,"~light3d")
tabtext[i++]=new Array(64,16,6,"~light3e")
tabtext[i++]=new Array(64,16,6,"~light3f")
tabtext[i++]=new Array(16,48,6,"~light4a")
tabtext[i++]=new Array(64,16,6,"~light5a")
tabtext[i++]=new Array(64,16,6,"~light5b")
tabtext[i++]=new Array(64,16,6,"~light5c")
tabtext[i++]=new Array(64,16,6,"~light5d")
tabtext[i++]=new Array(64,16,6,"~light5e")
tabtext[i++]=new Array(64,16,6,"~light5f")

var i=0;inner='';
var ndiv, nimg;
var cont=dg("texturepack_cont");

for(i=0;i<tabtext.length;i++)
{
ndiv = document.createElement('div'); 
ndiv.className='textpack_div';
nimg = document.createElement('img'); 
nimg.className='textpack_div';
nimg.src="texture/t/"+tabtext[i][3]+".jpg";
nimg.alt=tabtext[i][3];
nimg.setAttribute('onclick', "chci(this,ou_element)");
ndiv.appendChild(nimg);
ndiv.innerHTML+="<br/>"+tabtext[i][3]+" "+tabtext[i][0]+"x"+tabtext[i][1];
cont.appendChild(ndiv);
tabtext[i][4]=ndiv;
}
}



function texturepack_aff(deb)
{
if(!deb)deb=0;
if(!tabtext[1])load_tabtext()

var y=parseInt(dg("texturepack_height").value);
var p=parseInt(dg("texturepack_pack").value);
var tak,nom;
var ymin=y,ymax=y;

var app,app2;
if(dg("texturepack_name").value!='')nom=dg("texturepack_name").value.toLowerCase();
else nom='';


for(i=deb;i<tabtext.length;i++)
{
tak=0;
if(!y)tak=1
else if(tabtext[i][1]>=ymin&&tabtext[i][1]<=ymax){tak=1;}
if(nom&&tak)if(tabtext[i][3].toLowerCase().indexOf(nom)==-1){tak=0;}
if(tak)if(tabtext[i][2]!=p&&p!=0){tak=0}

if(tak)tabtext[i][4].style.display="block";
else tabtext[i][4].style.display="none";

if(i>=deb+256){setTimeout('texturepack_aff('+i+')',1);break;}
}

}

function changetext()
{
if(bufdel.title.split(',')[0]=="caisse")
{
	 texturepack('changetext',parseInt(bufdel.style.width)*2);
}
else if(bufdel.title.split(',')[1].substring(0,3)=="toi")texturepack('roof');
else texturepack('changetext');
}


var option_block;
function affoption()
{
option_block=bufdel;
var queltype=bufdel.title.split(',')[0]

if(queltype=="mur"||queltype=="caisse")
{
var form=dg("optionform");
var q=option_block.title.split('&');


if(!q[1])q[1]='';

if(q[1].charAt(0)=='P')form.option1[1].checked=true;
else if(q[1].charAt(0)=='C'){form.option1[2].checked=true;dg("option13").value=q[1].substring(1);}
else form.option1[0].checked=true;

if(!q[2])q[2]='';

if(q[1].charAt(0)=='T'||q[2].charAt(0)=='T')
{
	form.option2.checked=true;
	if(q[1].charAt(0)=='T')dg("option21").value=q[1].substring(1);
	else dg("option21").value=q[2].substring(1);
}
else form.option2.checked=false;
dg("divoption1").style.display='block';
dg("divoption2").style.display='none';
}
else //toi
{
var qobj=bufdel.title.split(",");
var qoption=qobj[1].split(".");
if(!qoption[4])qoption.push("-1");
if(!qoption[5])qoption.push("=0cstrike_mj2sg");
if(!qoption[6])qoption.push("0-144");
var min=parseInt(qoption[6].split('-')[0]);
var max=parseInt(qoption[6].split('-')[1]);
dg("selr1").style.top=(144-min)+'px';
dg("selr2").style.top=(144-max)+'px';


dg("divoption1").style.display='none';
dg("divoption2").style.display='block';
}
dg("divoption").style.display='block';
}

function gooption()
{
var title=option_block.title;

if(title.split(",")[1].substring(0,3)=="toi")return;

var form=dg("optionform");

var v='';
if (form.option1[1].checked==true)v='&P';
else if (form.option1[2].checked==true)v='&C'+dg("option13").value;
if (form.option2.checked==true)
{
var v2=parseInt(dg("option21").value);
if(v2>255){v2=255;dg("option21").value=v2}

/*
var opa=v2/5;
if(opa<10)opa=10;
n ? option_block.style.opacity=opa/100 : option_block.style.filter="alpha(opacity="+opa+")";
*/
v+='&T'+v2;

}
option_block.title=title.split('&')[0]+v;
change(option_block);
}

function stemps()
{
var currentTime = new Date()
debut=currentTime.getTime();
}

function changemapname(x)
{
var chaine=x.value;
var CaracteresInterdits = "\`\�\�\%\*\,\.\?\;\:\�\!\#\$\�\�\(\)\~\/\\\'\=\+\{\}\[\]|^@&\"\"\<\>���������������������������������������������������������������� ";
var i=0;
var Result = true;
var fin=chaine.length;

//Boucle qui extrait chaque lettre de 'chaine' et qui regarde si elle correspond � un caract�re interdit
   for (var i=0; i<fin; i++) {
      carac = chaine.substring(i,i+1);
      if (CaracteresInterdits.indexOf(carac)!=(-1)){;
         Result = false;
      }
   }

if (Result==false){dg("inputmapnameverif").innerHTML="Wrong Name";x.value=lastgoodname;}
else
{
	dg("inputmapnameverif").innerHTML='';
	lastgoodname=chaine
	change(x);
	change(x);
}
}

var error_msg_send=[]
var jsErrorLogger = {
  URI: '/jserrorlog/',
  onError: function(msg, file_loc, line_no) {
    var data = {
      message: msg,
         file: file_loc,
         line: line_no
    } ;
    try { 
		var msg = "errorjs.php?m="+data.message+"&f="+data.file+"&l="+data.line
		if(error_msg_send.includes(msg))
			return;
			error_msg_send.push(msg)
		file(msg); // moi
    } catch (e) { 
      return false; 
    }                            
    return true;
  }
} ;
window.onerror = jsErrorLogger.onError ;
</script>
</head>
<body onload="webGLStart()">


<DIV id="affplaf" class="cur" style="display:none;border:1px solid black;top:48px; left:48px; width:800px; height:512px;position:absolute;background-color:#ffffff;overflow: auto;z-index:13">
<img onClick="javascript:prop('affplaf')" src="close.gif" style="cursor:pointer" align="right" alt="Fermer la fenetre">
<center>
<div  style="width:200px;height:100%;float:left;">


<input type="button" value="Верх" onclick="texturepack('dessu')"/><br/>
<input type="button" value="Средний :" onclick="texturepack('milie')"/><br/>
<input type="button" value="Ниже" onclick="texturepack('desso')"/><br/>


</div>


<div style="width:100px;height:100%;">
Результат<br/>
<input type="button" onClick="javascript:gplaf()" value="Ok">
<br/>
<img src="texture/mur/plaf-c3a1b_w7.jpg" alt="c3a1b_w7" id="plaf-desu" onclick="texturepack('dessu')"><br />
<img src="texture/mur/babtech_bordl9.png" alt="babtech_bordl9" id="plaf-mil" onclick="texturepack('milie')"><br />
<img src="texture/mur/plaf-fifties_ceil01.jpg" alt="fifties_ceil01" id="plaf-desou"onclick="texturepack('desso')">


</div>
</center>
</DIV>


<div onclick="ejs_context_close()" class="cm" id="cont_box" style="background-color:#9D9DA1;z-index:128;width:200px;height:70px;visibility:hidden;border-radius:48px;opacity:0.7;cursor: default;">
<div onclick="ct('d')" class="cm cm2" style="padding-top:4px;top:14px;left:70px;width:64px;height:26px;background-color:#FFFD89;border-radius:16px;border:3px">Удалить</div>
<div onclick="ct('c')" class="cm cm2" style="top:48px;left:36px;width:48px;height:20px;background-color:#FFFD89;border-radius:8px">Копировать</div>
<div onclick="ct('p')" class="cm cm2" style="top:48px;left:120px;width:48px;height:20px;background-color:#FFFD89;border-radius:8px;">Вставить</div>
<div id="boutonchangetext" onclick="changetext()" class="cm cm2" style="top:22px;left:140px;width:48px;height:14px;background-color:#FFFD89;border-radius:8px;font-size:10px;">Текстура</div>
<div id="boutonoption" onclick="affoption()" class="cm cm2" style="top:22px;left:18px;width:48px;height:14px;background-color:#FFFD89;border-radius:8px;font-size:10px;">Опция</div>
</div>

<div id="divoption" style="background-color:#FFF;z-index:128;width:350px;height:148px;display:none;cursor: default;top:150px;left:300px;position:absolute;border : 2px solid black;">
<img src="close.gif" style="cursor:pointer" onClick="this.offsetParent.style.display='none';gooption()" align="right" alt="Fermer la fenetre">
<div id="divoption1">
<form id="optionform">
<table>
<tr>
<td>Нормально :</td><td><input type="radio" value="0" name="option1"/></td><td>&nbsp;</td><td>&nbsp;</td></tr>
<td>Сносно :</td><td><input type="radio" value="1" name="option1"/></td><td>&nbsp;</td><td>&nbsp;</td></tr>
<td>Хрупко :</td><td><input type="radio" value="2" name="option1"/></td><td> Рястянуть :</td><td><input type="text" id="option13" value="50" onclick="dg('optionform').option1[2].checked=true;" size="6"/></td></tr>
<td>Прозрачно :</td><td><input type="checkbox" name="option2"/></td><td>0->255</td><td><input type="text" id="option21" value="150" onclick="dg('optionform').option2.checked=true"  size="6"/></td></tr>
</table>
</form>
</div>
<div id="divoption2" style="background-image: url(gign.png); background-position: right bottom; background-repeat: no-repeat;">
<div id="divselroof" style="width:200px;height:144px;float:left;background-image: url('dimmurr.png');position:absolute">
<img id="selr2" class="selmur" style="top:0px;" src='selmur.png' alt='ou1'>
<img id="selr1" class="selmur" style="top:144px;margin-top:-3px;" src='selmur.png' alt='ou2'>
</div>
</div>
</div>


<div class="tst" id="tst" style="top:24px; left:376px; width:800px; height:608px;position:absolute;z-index:1;">
<DIV style="top:0px; left:0px; width:1296px; height:16px; background-image:url(mur.bmp); position:absolute;z-index:1;"></DIV>
<DIV style="top:576px; left:0px; width:1296px; height:14px; background-image:url(mur.bmp); position:absolute;z-index:1;"></DIV>
<DIV style="top:0px; left:0px; width:16px; height:576px; background-image:url(mur.bmp); position:absolute;z-index:1;"></DIV>
<DIV style="top:0px; left:1296px; width:16px; height:590px; background-image:url(mur.bmp); position:absolute;z-index:1;"></DIV>
<DIV style=" top:16px;left:16px;width:1296px; height:570px; background-image: url('sans16.png');z-index:0;position:absolute"></DIV>
<DIV style="top:16px; left:656px; width:1px; height:560px; background-color:#333;z-index:1;position:absolute"></DIV>
<DIV id="divinfosizex" style="width:32px; height:16px; font-weight:bold; position:absolute;z-index:200"></DIV>
<DIV id="divinfosizey" style="width:32px; height:16px; font-weight:bold; position:absolute;z-index:200"></DIV>
</div>

<DIV id="prearm" style="display:none;position:absolute;z-index:10">
<img id="prearm2" style="width:76px;"alt="pre" src="arm/m3.jpg">
</DIV>


<DIV id="posa" style="top:0px; left:0px; width:700px; height:24px;position:absolute;z-index:2;">
<div type="button" onClick="prop('propmap')">Параметры карты</div>
<SELECT id="etage" onchange="eta()"><OPTION VALUE="0">0</OPTION><OPTION VALUE="1">1</OPTION>
<OPTION VALUE="2">2</OPTION><OPTION VALUE="3">3</OPTION></SELECT>
<div id="butsaveme" onMouseOver="prop_aff('saveme')">Save</div>
<div id="butloadme" onMouseOver="prop_aff('loadme')">Загрузить</div>
<div onClick="compil('')">Compiler</div>
<FORM id="leform" METHOD="POST" action="vrmloucompil.php">
<input type="hidden" NAME="infomap" id="mess" />
</FORM>
</div>

<div id="mvtst" class="tra" style="background-color:#ff8888;position:absolute;cursor:nw-resize;background-image: url('res.png');top:616px;left:856px;width:16px;height:16px;z-index:2">
</div>

<div id="mvtst3D" class="tra" style="background-color:#ff8888;position:absolute;cursor:nw-resize;background-image: url('res.png');top: 616px; left: 360px;width:16px;height:16px;z-index:2;">
</div>

<div onMouseOut="prop_hid(this)" class="menusaveload" id="loadme">
<span class="menuclick" onClick="sv('0')">Загрузить</span><br />
<span class="menuclick"  onClick="lmap('f')">Загрузить файл</span><br />
<span class="menuclick" onClick="lmap('r')">Загрузить случайную карту</span><br />
</div>


<div class="menusaveload" onMouseOut="prop_hid(this)" id="saveme" >
<span class="menuclick" onClick="sv('1')">Save</span><br />
<span class="menuclick" onClick="sv('2')">Сохранить файл</span>
</div>

<div style="top:22px; left:300px;position:absolute;display:none;background-color:#ffffff;z-index:100" id="infosave" >
Копировать/Вставить эту информацию в файл<img src="close.png" style="cursor:pointer" alt="Fermer la fenetre" onClick="javascript:prop('infosave')"><br />
<textarea id="textinf" rows="40" cols="40"></textarea>
<center><input type="button" id="butsave" onClick="javascript:chargeinfo(dg('textinf').value)" value="Load" ></center>
</div>


<DIV id="propmap" style="display:none;top:128px; left:64px; width:768px; height:320px;position:absolute;z-index:12;background-image: url('propmapback.png')">
<img src="close.gif" style="cursor:pointer;float:right;width:24px;" alt="Fermer la fenetre" onClick="prop('propmap')">
<span class="tab" id="dd1" onmouseover="aff('1')">Вид карты</span><img id="dd1e" src="pngt2end.png"><span class="tab" id="dd2" onmouseover="aff('2')">Текстура земли</span><img id="dd2e" src="pngt2end.png"><span class="tab" id="dd3" onmouseover="aff('3')">Текстура стен</span><img id="dd3e" src="pngt2end.png"><span class="tab" id="dd4" onmouseover="aff('4')">Небо</span><img id="dd4e" src="pngt2end.png"><span class="tab" id="dd5" onmouseover="aff('5')">Текстура персо</span><img id="dd5e" src="pngt2end.png"><span class="tab" id="dd6" onmouseover="aff('6')">Старт оружие</span><img id="dd6e" src="pngt2end.png">
<DIV id="propmap1" style="width:100%; height:100%;display:none">
<table>
<tr><td>
Map Name :
<input type="text" onkeyup="changemapname(this)" id="inputmapname" maxlength="30">
<span id="inputmapnameverif"></span>
<br />
<br />
Вид карты :<br />
<img id="env" src="texture/map/map1.jpg" alt="map1" title="env">
</td><td>

<table class="tabletmap">
<tr>
<td>Внешний :</td><td><img class="mapimg" src="texture/map/map1.jpg" alt="map1" onClick="chci(this,'env')"></td>
<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
<td>Ангар :</td><td><img class="mapimg" src="texture/map/map2.jpg" alt="map2" onClick="chci(this,'env')"></td>
</tr><tr>
<td>Космос :</td><td><img class="mapimg" src="texture/map/map3.jpg" alt="map3" onClick="chci(this,'env')"></td>
<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
<td>Арена : </td><td><img class="mapimg" src="texture/map/map4.jpg" alt="map4" onClick="chci(this,'env')"></td>
</tr></table>
</td></tr></table>
</DIV>
<DIV id="propmap2" style="width:100%; height:100%;display:none">
<table>
<tr><td width="24%">
Текстура земли :<br>
<input type="button" value="Texture Pack" onclick="texturepack('sol')"/>
<img id="fso" src="texture/sol/out_pave2.jpg" alt="out_pave2" title="sol">

</td><td>
<DIV class="tab2" style="width:570px;">
<table class="cur"><tr>
<td><center><img src="texture/t/cstrike_ft2mud.jpg" alt="cstrike_ft2mud" onClick="chci(this,'fso')"><br />&nbsp;<br />
<img src="texture/t/cstrike_fh4wttl.jpg" alt="cstrike_fh4wttl" onClick="chci(this,'fso')"></center></td>
<td><center><img src="texture/t/=0Sand.jpg" alt="=0Sand" onClick="chci(this,'fso')"><br />&nbsp;<br />
<img src="texture/t/out_snd1.jpg" alt="out_snd1" onClick="chci(this,'fso')"></center></td>
<td><center><img src="texture/t/out_pave1.jpg" alt="out_pave1" onClick="chci(this,'fso')"><br />&nbsp;<br />
<img src="texture/t/out_pave2.jpg" alt="out_pave2" onClick="chci(this,'fso')"></center></td>
<td><center><img src="texture/t/out_grnd1.jpg" alt="out_grnd1" onClick="chci(this,'fso')"><br />&nbsp;<br />
<img src="texture/t/cstrike_me4dcln.jpg" alt="cstrike_me4dcln" onClick="chci(this,'fso')"></center></td>
</tr></table>
</DIV>
</td>
</tr>
</table>
</DIV>

<DIV id="propmap3" style="width:100%; height:100%;overflow:auto">
<table>
<tr><td>
Фактура наружных стен :<br />
<input type="button" value="Texture Pack" onclick="texturepack('muren')"/><br/>
<img id="fto" src="texture/t/=0csSandWall.jpg" alt="=0csSandWall" title="mur">
</td><td>
<DIV class="tab2" style="width:570px;">
<table class="cur"><tr>
<td><img src="texture/t/=0csSandWall.jpg" alt="=0csSandWall" onClick="chci(this,'fto')"></td>
<td><img src="texture/t/=0cstrike_wb6bk.jpg" alt="=0cstrike_wb6bk" onClick="chci(this,'fto')"></td>
<td><img src="texture/t/=0out_rk3.jpg" alt="=0out_rk3" onClick="chci(this,'fto')"></td>
<td><img src="texture/t/=0out_wall8.jpg" alt="=0out_wall8" onClick="chci(this,'fto')"></td>
<td><img src="texture/t/c1a0_labw4.jpg" alt="c1a0_labw4" onClick="chci(this,'fto')"></td>
<td><img src="texture/t/c2a4e_w1c.jpg" alt="c2a4e_w1c" onClick="chci(this,'fto')"></td>
<td><img src="texture/t/cstrike_wb6pln4.jpg" alt="cstrike_wb6pln4" onClick="chci(this,'fto')"></td>
<td><img src="texture/t/cstrike_wr7pln.jpg" alt="cstrike_wr7pln" onClick="chci(this,'fto')"></td>
<td><img src="texture/t/=0AzWll.jpg" alt="=0AzWll" onClick="chci(this,'fto')"></td>
</tr></table></DIV></td></tr></table></DIV>

<DIV id="propmap4" style="width:100%; height:100%;overflow:auto">
<table><tr><td>
Вид неба :<br />
<img id="fci"src="texture/ciel/TrainYard.jpg" alt="TrainYard" title="ciel">
</td><td>
<DIV class="tab2" style="width:500px;">
<img class="skyimg" src="texture/ciel/TrainYard.jpg" alt="TrainYard" onClick="chci(this)">
<img class="skyimg" src="texture/ciel/snow.jpg" alt="snow" onClick="chci(this)">
<img class="skyimg" src="texture/ciel/DrkG.jpg" alt="DrkG" onClick="chci(this)">
<img class="skyimg" src="texture/ciel/grnplsnt.jpg" alt="grnplsnt" onClick="chci(this)">
<img class="skyimg" src="texture/ciel/office.jpg" alt="office" onClick="chci(this)">
<img class="skyimg" src="texture/ciel/tornsky.jpg" alt="tornsky" onClick="chci(this)">
<img class="skyimg" src="texture/ciel/tsccity_.jpg" alt="tsccity_" onClick="chci(this)">
<img class="skyimg" src="texture/ciel/morningdew.jpg" alt="morningdew" onClick="chci(this)">
<img class="skyimg" src="texture/ciel/city1.jpg" alt="city1" onClick="chci(this)">
<img class="skyimg" src="texture/ciel/Des.jpg" alt="Des" onClick="chci(this)">
</DIV></td></tr></table></DIV>

<DIV id="propmap5" style="width:100%; height:100%">

Текстура персо<br />
png,jpg,gif Пожалуйста в 128x128<br />
<iframe src="compil/uptxt.php" style="height:200px;width:350px;border:0px;"></iframe>

</DIV>

<DIV id="propmap6" style="width:100%; height:300px;overflow:auto;">
<input type=checkbox onclick="ammoa(this)" id='specialammo'>Оружие в начале раунда<div id="cachearme" style="display:none">
<br/>
<input id="ammo1" value="0000000000000000000000000" type="hidden"/>
<table class="cachearmetable">
<tr><td><input type=checkbox onchange="ammo(1,0,this)" id='ammo10'></td><td>Knife</td><td><input type=checkbox onchange="ammo(1,1,this)" id='ammo11'></td><td>Glock 18 (9mm)</td><td><input type=checkbox onchange="ammo(1,2,this)" id='ammo12'></td><td>USP (45acp)</td><td>&nbsp;</td><td>&nbsp;</td></tr>
<tr><td><input type=checkbox onchange="ammo(1,3,this)" id='ammo13'></td><td>p228 (357sig)</td><td><input type=checkbox onchange="ammo(1,4,this)" id='ammo14'></td><td>Elite (9mm)</td><td><input type=checkbox onchange="ammo(1,5,this)" id='ammo15'></td><td>Desert Eagle (50ae)</td><td><input type=checkbox onchange="ammo(1,6,this)" id='ammo16'></td><td>Five Seven (57mm)</td></tr>

<tr><td><input type=checkbox onchange="ammo(1,7,this)" id='ammo17'></td><td>m3 (12gauge)</td><td><input type=checkbox onchange="ammo(1,8,this)" id='ammo18'></td><td>xm1014 (12gauge)</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td></tr>

<tr><td><input type=checkbox onchange="ammo(1,9,this)" id='ammo19'></td><td>mp5 (9mm)</td><td><input type=checkbox onchange="ammo(1,10,this)" id='ammo110'></td><td>ump45 (45acp)</td>		<td>&nbsp;</td><td>&nbsp;</td>						<td>&nbsp;</td><td>&nbsp;</td></tr>
<tr><td><input type=checkbox onchange="ammo(1,11,this)" id='ammo111'></td><td>tmp (9mm)</td><td><input type=checkbox onchange="ammo(1,12,this)" id='ammo112'></td><td>mac10 (45acp)</td>		<td><input type=checkbox onchange="ammo(1,13,this)" id='ammo113'></td><td>p90 (57mm)</td>			<td>&nbsp;</td><td>&nbsp;</td></tr>

<tr><td><input type=checkbox onchange="ammo(1,14,this)" id='ammo114'></td><td>AK47 (762NATO)</td><td><input type=checkbox onchange="ammo(1,15,this)" id='ammo115'></td><td>M4 (556NATO)</td>		<td><input type=checkbox onchange="ammo(1,16,this)" id='ammo116'></td><td>sg552 (556NATO)</td>	<td><input type=checkbox onchange="ammo(1,17,this)" id='ammo117'></td><td>Steyr Aug (556NATO)</td></tr>
<tr><td><input type=checkbox onchange="ammo(1,18,this)" id='ammo118'></td><td>Scout (762NATO)</td><td><input type=checkbox onchange="ammo(1,19,this)" id='ammo119'></td><td>Artic (338magnum)</td>	<td><input type=checkbox onchange="ammo(1,20,this)" id='ammo120'></td><td>g3sg1 (762NATO)</td><td><input type=checkbox onchange="ammo(1,21,this)" id='ammo121'></td><td>sg550 (556NATO)</td></tr>
<tr><td><input type=checkbox onchange="ammo(1,22,this)" id='ammo122'></td><td>m249 (556NATObox)</td><td><input type=checkbox onchange="ammo(1,23,this)" id='ammo123'></td><td>FAMAS (762NATO)</td>		<td><input type=checkbox onchange="ammo(1,24,this)" id='ammo124'></td><td>galil (556NATO)</td><td>&nbsp;</td><td>&nbsp;</td><td></tr>
</table>
<input id="ammo2" value="00000000000000" type="hidden"/>
Ammo :
<table class="cachearmetable">
<tr><td><input type=checkbox  onchange="ammo(2,0,this)" id='ammo20'></td><td>Kevlar</td><td><input type=checkbox  onchange="ammo(2,1,this)" id='ammo21'></td><td>HE grenade</td><td><input type=checkbox onchange="ammo(2,2,this)" id='ammo22'></td><td>Smoke grenade</td><td><SELECT onchange="ammo(2,3,this)" id='ammo23'><OPTION VALUE="0">0</OPTION><OPTION VALUE="1">1</OPTION><OPTION VALUE="2">2</OPTION></SELECT></td><td>Flash grenade</td><td></tr>

<tr><td><SELECT onchange="ammo(2,4,this)" id='ammo24'><OPTION VALUE="0">0</OPTION><OPTION VALUE="1">1</OPTION><OPTION VALUE="2">2</OPTION><OPTION VALUE="3">3</OPTION><OPTION VALUE="4">4</OPTION></SELECT></td><td>9mm</td>		<td><SELECT onchange="ammo(2,5,this)" id='ammo25'><OPTION VALUE="0">0</OPTION><OPTION VALUE="1">1</OPTION><OPTION VALUE="2">2</OPTION><OPTION VALUE="5">5</OPTION><OPTION VALUE="9">9</OPTION></SELECT></td><td>45acp</td>	<td><SELECT onchange="ammo(2,6,this)" id='ammo26'><OPTION VALUE="0">0</OPTION><OPTION VALUE="1">1</OPTION><OPTION VALUE="2">2</OPTION><OPTION VALUE="5">5</OPTION></SELECT></td><td>50ae</td><td><SELECT onchange="ammo(2,7,this)" id='ammo27'><OPTION VALUE="0">0</OPTION><OPTION VALUE="1">1</OPTION><OPTION VALUE="2">2</OPTION></SELECT></td><td>57mm</td><td></tr>
<tr><td><SELECT onchange="ammo(2,8,this)" id='ammo28'><OPTION VALUE="0">0</OPTION><OPTION VALUE="1">1</OPTION><OPTION VALUE="2">2</OPTION><OPTION VALUE="4">4</OPTION></SELECT></td><td>357sig</td>
<td><SELECT onchange="ammo(2,9,this)" id='ammo29'><OPTION VALUE="0">0</OPTION><OPTION VALUE="1">1</OPTION><OPTION VALUE="2">2</OPTION><OPTION VALUE="4">4</OPTION></SELECT></td><td>buckshot</td>
<td><SELECT onchange="ammo(2,10,this)" id='ammo210'><OPTION VALUE="0">0</OPTION><OPTION VALUE="1">1</OPTION><OPTION VALUE="2">2</OPTION><OPTION VALUE="3">3</OPTION></SELECT></td><td>762NATO</td>
<td><SELECT onchange="ammo(2,11,this)" id='ammo211'><OPTION VALUE="0">0</OPTION><OPTION VALUE="1">1</OPTION><OPTION VALUE="2">2</OPTION><OPTION VALUE="3">3</OPTION></SELECT></td><td>556NATO</td><td></tr>
<tr>

<td><SELECT onchange="ammo(2,12,this)" id='ammo212'><OPTION VALUE="0">0</OPTION><OPTION VALUE="1">1</OPTION><OPTION VALUE="2">2</OPTION><OPTION VALUE="4">4</OPTION><OPTION VALUE="7">7</OPTION></SELECT></td><td>556NATObox</td><td><SELECT onchange="ammo(2,13,this)" id='ammo213'><OPTION VALUE="0">0</OPTION><OPTION VALUE="1">1</OPTION><OPTION VALUE="2">2</OPTION><OPTION VALUE="3">3</OPTION></SELECT></td><td>338magnum</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td>&nbsp;</td><td></tr>
</table>
</div>
</DIV>

</DIV>



<DIV class="tra" id="tt" style="top: 640px; left: 776px; width:192px;height:13px; position:absolute;background-color:#000000;cursor:move;z-index:11">
<img src="close.png" style="cursor:pointer"onClick="javascript:this.offsetParent.offsetParent.removeChild(this.offsetParent)" align="right" alt="Fermer la fenetre">
<img src="max.bmp" style="cursor:pointer"onClick="prop('blatxt')" align="right" alt="mod.">
<font size="1" color="white"><b>&nbsp;Mini Chat-Box</b></font>
<div style="position:absolute;top:13px;width:128px;height:24px;left:82px;visibility: alpha(opacity = 0);opacity:0;"></div>
<iframe id="blatxt" src="abb_iframe.php?l=ru" style="width:190px;height:240px;border:1px solid black"></iframe>
</DIV>

<DIV class="tra" id="tt" style="top: 640px; left: 568px; width:192px;height:13px; position:absolute;background-color:#000000;cursor:move;z-index:11">
<img src="max.bmp" style="cursor:pointer"onClick="prop('dte')" align="right" alt="mod.">
<font size="1" color="white"><b>&nbsp;Texture</b></font>
<DIV style="border:1px solid black;background-color:#ffffff" id="dte">
<center>
<table><tr VALIGN="top">
<td>
<center>
<input type="button" onClick="texturepack('mur')" value="Выбрать текстуру"><br />
<input type="button" onClick="javascript:prop('affplaf')" value="Выбрать потолок"><br />
</center>
</td></tr><tr>
<td>




<div id="divselmur" style="width:16px;height:128px;float:left;background-image: url('dimmur.png');position:absolute">
<img id="sel2" class="selmur" style="top:0px;" src='selmur.png' alt='ou1'>
<img id="sel1" class="selmur" style="top:128px;margin-top:-3px;" src='selmur.png' alt='ou2'>
</div>




<img src="texture/t/=0out_w3.jpg" alt="=0out_w3" id="txtb" style="cursor:pointer;margin-left:24px" onClick="texturepack('mur')"></td></tr></table>
<input type="button" onClick="javascript:nvca('mur',128,'#888888')" value="Создать стену" id="butcrp"><BR>
<input style="display:none" type="button" onClick="javascript:nvca('poly',128,'#888888')" value="Polygon" id="butcrp2"><BR>
</center>
</DIV>
</DIV>

<DIV class="tra" id="tt" style="top:640px;left:152px;width:192px;height:13px; position:absolute;background-color:#000000;cursor:move;z-index:11">
<img src="max.bmp" style="cursor:pointer"onClick="prop('dtc')" align="right" alt="mod.">
<font size="1" color="white"><b>&nbsp;Ящик</b></font>
<DIV style="border:1px solid black;background-color:#ffffff" id="dtc">
<center>
<input type="button" onClick="javascript:nvca('caisse',32,'#cccc22')" value="Создать ящик"><br />
<input type="button" onClick="javascript:prop('affcais')" value="Выбрять ящик"><br />
<img id="cai" alt="bcrate03" src="texture/t/bcrate03.jpg" onClick="javascript:prop('affcais')">
</center>
</DIV>
</DIV>

<DIV id="affcais" class="cur" style="display:none;border:1px solid black;top:48px; left:48px; width:800px; height:512px;position:absolute;background-color:#ffffff;overflow: auto;z-index:13">
<img src="close.png" style="cursor:pointer" align="right" alt="Fermer la fenetre" onClick="javascript:prop('affcais');">
<table width="100%"><tr style="background-image: url('gign.png') ;background-position : bottom right;background-repeat: no-repeat;"><td>
<img src="texture/t/SandCrtLrgSd.jpg" alt="SandCrtLrgSd" onClick="javascript:chci(this,'cai')">
<img src="texture/t/AzStatB.jpg" alt="AzStatB" onClick="javascript:chci(this,'cai')">
<img src="texture/t/crate24.jpg" alt="crate24" onClick="javascript:chci(this,'cai')">
<img src="texture/t/bcrate03.jpg" alt="bcrate03" onClick="javascript:chci(this,'cai')">
<img src="texture/t/bcrate02.jpg" alt="bcrate02" onClick="javascript:chci(this,'cai')">
<img src="texture/t/bcrate09b.jpg" alt="bcrate09b" onClick="javascript:chci(this,'cai')">
<img src="texture/t/SandCrtSmSd.jpg" alt="SandCrtSmSd" onClick="javascript:chci(this,'cai')">
<img src="texture/t/xcrate11b.jpg" alt="xcrate11b" onClick="javascript:chci(this,'cai')">
<img src="texture/t/crate23.jpg" alt="crate23" onClick="javascript:chci(this,'cai')">
</td></tr></table>
</DIV>

<DIV class="tra" id="tt" style="top:640px;left:360px;width:192px;height:13px; position:absolute;background-color:#000000;cursor:move;z-index:11">
<img src="max.bmp" style="cursor:pointer"onClick="prop('dto')" align="right" alt="mod.">
<font size="1" color="white"><b>&nbsp;Обьекты</b></font>
<DIV style="border:1px solid black;background-color:#ffffff" id="dto">
<center>
<input type="button" onClick="javascript:nvca('obj',32,'')" value="Положить объект"><br />
<input type="button" onClick="javascript:prop('affobj')" value="Выбрать обьект"><br />
<img id="obj" src="texture/obj/terro.png" alt="terro.terro.64.64" onClick="javascript:prop('affobj')">
</center>
</DIV>
</DIV>





<DIV id="affobj" class="cur" style="display:none;border:1px solid black;top:48px; left:48px; width:800px; height:512px;position:absolute;background-color:#ffffff;overflow: auto;z-index:13">
<img onClick="javascript:prop('affobj')" src="close.png" style="cursor:pointer;position: sticky;top: 0px;" align="right" alt="Fermer la fenetre" >
<table width="100%">
<tr>
<tr>
<td>CT<br /><img src="texture/obj/ct.png" alt="ct.ct.64.64"  onClick="javascript:chci(this,'obj')"></td>
<td>Terro<br /><img src="texture/obj/terro.png" alt="terro.terro.64.64" onClick="javascript:chci(this,'obj')"></td>
<td>Заложник<br /><img src="texture/obj/otage.png" alt="otage.otage.64.64" onClick="javascript:chci(this,'obj')"></td>
</tr>
<tr>
<td>Bomb site<br /><img src="texture/obj/bomb.png" alt="bomb.bomb.128.128" onClick="javascript:chci(this,'obj')"></td>
<td>Rescue Area<br /><img src="texture/obj/brescue.png" alt="brescue.brescue.128.128" onClick="javascript:chci(this,'obj')"></td>
<td></td>
<td></td>
</tr>
<tr>
<td>BuyZone CT<br /><img src="texture/obj/buyct.png" alt="buyct.buyct.128.128" onClick="javascript:chci(this,'obj')"></td>
<td>BuyZone Terro<br /><img src="texture/obj/buyt.png" alt="buyt.buyt.128.128" onClick="javascript:chci(this,'obj')"></td>
<td></td>
</tr>
<tr>
<td>Лестница<br /><img src="texture/obj/{ladder1.png" alt="ech.{ladder1.32.32" onClick="javascript:chci(this,'obj')"></td>
<td>взрывной ящик<br /><img src="texture/obj/bcrate09a.png" alt="cexplo.bcrate09a.64.64" onClick="javascript:chci(this,'obj')"></td>
<td>Бочка<br /><img src="texture/obj/tonn.png" alt="tonn.tonntop.48.48" onClick="javascript:chci(this,'obj')"></td>
</tr>
<tr>
<td>Дверь :<br /><img src="texture/obj/por1.png" alt="por1.por1.140.64" onClick="javascript:chci(this,'obj')"></td>
<td><br /><img src="texture/obj/por2.png" alt="por2.por2.64.140" onClick="javascript:chci(this,'obj')"></td>
<td><br /><img src="texture/obj/por3.png" alt="por3.por3.140.64" onClick="javascript:chci(this,'obj')"></td>
<td><br /><img src="texture/obj/por4.png" alt="por4.por4.64.140" onClick="javascript:chci(this,'obj')"></td>
<td></td>
</tr>

<tr>
<td>Ступенька1<br /><img src="texture/obj/esca1.png" alt="esca1.esca1.192.64" onClick="javascript:chci(this,'obj')"></td>
<td>Ступенька2<br /><img src="texture/obj/esca2.png" alt="esca2.esca2.192.64" onClick="javascript:chci(this,'obj')"></td>
<td>Neon<br /><img src="texture/obj/~light3c.png" alt="lamp1.~light3c.64.16" onClick="javascript:chci(this,'obj')"></td>
</tr>
<tr>
<td>Texture Perso<br /><img id="latext2" src="texture/obj/perso1.png" alt="perso1.perso1top.128.16" onClick="javascript:chci(this,'obj')"></td>
<td></td>
<td></td>
</tr>
<tr>
<td>Растение :<br /><img src="texture/obj/plant1top.png" alt="preload" style="display:none"><img src="texture/obj/plant1.jpg" alt="plant1.plant1top.192.192.0" onClick="javascript:chci(this,'obj')"></td>
<td><br /><img src="texture/obj/plant2.jpg" alt="plant2.plant2.32.32" onClick="javascript:chci(this,'obj')"></td>
<td><br /><img src="texture/obj/plant3.jpg" alt="plant3.plant3top.160.160" onClick="javascript:chci(this,'obj')"></td>
</tr>

<tr>
<td>Бассейн<br /><img src="texture/obj/bpisc.png" alt="bpisc.bpisc.64.64" onClick="javascript:chci(this,'obj')"></td>
<td>Глубокий бассейн<br /><img src="texture/obj/bpisc2.png" alt="bpisc2.bpisc2.64.64" onClick="javascript:chci(this,'obj')"></td>
<td>Небьющееся стекло<br /><img src="texture/obj/glassblue2.png" alt="bglas.bglas.64.64" style="width:64; height:64px"onClick="javascript:chci(this,'obj')"></td>
<td>Бьющееся стекло<br /><img src="texture/obj/bglassblue2.png" alt="bglas2.bglas2.64.64" style="width:64; height:64px"onClick="javascript:chci(this,'obj')"></td>
</tr>
<tr>
<td><img src="texture/obj/toi1.jpg" alt="toi1.toi1.128.128.-1.=0cstrike_mj2sg" onClick="javascript:chci(this,'obj')"></td>
<td><img src="texture/t/=0cstrike_mj2sg.jpg" alt="preload" style="display:none" id="preloadtoi"><img src="texture/obj/toi2.jpg" alt="toi2.toi2.128.128.-1.=0cstrike_mj2sg" onClick="javascript:chci(this,'obj')"></td>
<td><img src="texture/obj/toi3.jpg" alt="toi3.toi3.128.128.-1.=0cstrike_mj2sg" onClick="javascript:chci(this,'obj')"></td>
<td> </td>
</tr>
<tr>
<td><img src="texture/obj/toi4.jpg" alt="toi4.toi4.128.128" onClick="javascript:chci(this,'obj')"></td>
<td><img src="texture/obj/toi5.jpg" alt="toi5.toi5.128.128" onClick="javascript:chci(this,'obj')"></td>
<td><img src="texture/obj/toi6.jpg" alt="toi6.toi6.128.128" onClick="javascript:chci(this,'obj')"></td>
<td> </td>
</tr>
<tr>
<td><img src="texture/obj/toi7.jpg" alt="toi7.toi7.128.128.-1.=0cstrike_mj2sg" onClick="javascript:chci(this,'obj')"></td>
<td><img src="texture/obj/toi8.jpg" alt="toi8.toi8.128.128.-1.=0cstrike_mj2sg" onClick="javascript:chci(this,'obj')"></td>
<td><img src="texture/obj/toi9.jpg" alt="toi9.toi9.128.128.-1.=0cstrike_mj2sg" onClick="javascript:chci(this,'obj')"></td>
<td></td>
</tr>
<tr>
<td><img src="texture/obj/tel1in.png" alt="tel1in.tel1in.96.96" onClick="javascript:chci(this,'obj')"></td>
<td><img src="texture/obj/tel1out.png" alt="tel1out.tel1out.96.96" onClick="javascript:chci(this,'obj')"></td>
<td><img src="texture/obj/tel2in.png" alt="tel2in.tel2in.96.96" onClick="javascript:chci(this,'obj')"></td>
<td><img src="texture/obj/tel2out.png" alt="tel2out.tel2out.96.96" onClick="javascript:chci(this,'obj')"></td>
</tr>
</table>


<br/><center><b>Объекты ниже включаются только в недавнем браузере!</b></center>

<table>
<tr>
<td>Text Perso rot.<br /><img src="texture/obj/textp.png" alt="textp.textp.144.144.0" onClick="javascript:chci(this,'obj')"></td>
<td>Дверь CS (как в de_dust)<br /><img src="texture/obj/gpasg.png" alt="preload" style="display:none"><img src="texture/obj/gpasg.jpg" alt="gpasg.gpasg.256.256.0" onClick="javascript:chci(this,'obj')"></td>
<td></td>
</tr>
<tr>
<td>Ступенька<br /><img src="texture/obj/esca.png" alt="esca.esca.228.228.0" onClick="javascript:chci(this,'obj')"></td>
<td><br /><img src="texture/obj/esca22.png" alt="esca22.esca22.192.192.0" onClick="javascript:chci(this,'obj')"></td>
<td>Мебель<br /><img src="texture/obj/arm1.png" alt="arm1.arm1.144.144.0" onClick="javascript:chci(this,'obj')"></td>
</tr>
<tr>
<td>Стол<br /><img src="texture/obj/table.png" alt="table.table.160.160.0" onClick="javascript:chci(this,'obj')"></td>
<td>Стул<br /><img src="texture/obj/chaise.png" alt="chaise.chaise.64.64.0" onClick="javascript:chci(this,'obj')"></td>
<td>Скрытый ящик<br /><img src="texture/obj/caiscach.png" alt="caiscach.caiscach.128.128.0" onClick="javascript:chci(this,'obj')"></td>
</tr>
<tr>
<td>Письменный стол<br /><img src="texture/obj/tbureau.png" alt="tbureau.tbureau.160.160.0" onClick="javascript:chci(this,'obj')"></td>
<td>Окно<br /><img src="texture/obj/tfene1.png" alt="tfene1.tfene1.128.128.0" onClick="javascript:chci(this,'obj')"></td>
<td><br /></td>
</tr>
<tr>
<td>Распределитель<br /><img src="texture/obj/tdist1.png" alt="preload" style="display:none"><img src="texture/obj/tdist1f.png" alt="tdist1.tdist1.96.96.0" onClick="javascript:chci(this,'obj')"></td>
<td><br /><img src="texture/obj/tdist2.png" alt="preload" style="display:none"><img src="texture/obj/tdist2f.png" alt="tdist2.tdist2.96.96.0" onClick="javascript:chci(this,'obj')"></td>
<td><br /><img src="texture/obj/tdist3.png" alt="preload" style="display:none"><img src="texture/obj/tdist3f.png" alt="tdist3.tdist3.96.96.0" onClick="javascript:chci(this,'obj')"></td>
</tr>
</table>

</DIV>


<DIV class="tra" id="tt" style="top:640px;left:8px;width:132px;height:12px; position:absolute;background-color:#000000;cursor:move;z-index:13">
<img src="max.bmp" style="cursor:pointer"onClick="prop('dta')" align="right" alt="mod.">
<font size="1" color="white"><b>&nbsp;Оружие</b></font>
</DIV>
<DIV id="dta" class="cur" style="top:652px;; left: 8px;border:1px solid black;background-color:#ffffff;height:192px;width:130px;overflow:auto;position:absolute;z-index:13">
<center>
<img alt="11" src="arm/m3.jpg" style="width:110px" onClick="javascript:nvca('arm,11',16,'#888888')">
<img alt="12" src="arm/xm1014.jpg" style="width:110px" onClick="javascript:nvca('arm,12',16,'#888888')">
<img alt="1" src="arm/tmp.jpg" style="width:110px" onClick="javascript:nvca('arm,1',16,'#888888')">
<img alt="3" src="arm/mac10.jpg" style="width:110px" onClick="javascript:nvca('arm,3',16,'#888888')">
<img alt="0" src="arm/mp5.jpg" style="width:110px" onClick="javascript:nvca('arm,0',16,'#888888')">
<img alt="2" src="arm/p90.jpg" style="width:110px" onClick="javascript:nvca('arm,2',16,'#888888')">
<img alt="4" src="arm/ak47.jpg" style="width:110px" onClick="javascript:nvca('arm,4',16,'#888888')">
<img alt="6" src="arm/m4a1.jpg" style="width:110px" onClick="javascript:nvca('arm,6',16,'#888888')">
<img alt="5" src="arm/sig552.jpg" style="width:110px" onClick="javascript:nvca('arm,5',16,'#888888')">
<img alt="7" src="arm/steyraug.jpg" style="width:110px" onClick="javascript:nvca('arm,7',16,'#888888')">
<img alt="9" src="arm/g3.jpg" style="width:110px" onClick="javascript:nvca('arm,9',16,'#888888')">
<img alt="8" src="arm/scout.jpg" style="width:110px" onClick="javascript:nvca('arm,8',16,'#888888')">
<img alt="10" src="arm/artic.jpg" style="width:110px" onClick="javascript:nvca('arm,10',16,'#888888')">
<img alt="13" src="arm/m249.jpg" style="width:110px" onClick="javascript:nvca('arm,13',16,'#888888')">
<img alt="15" src="arm/gre.jpg" style="width:110px" onClick="javascript:nvca('arm,15',16,'#888888')">
<img alt="18" src="arm/smo.jpg" style="width:110px" onClick="javascript:nvca('arm,18',16,'#888888')">
<img alt="14" src="arm/fla.jpg" style="width:110px" onClick="javascript:nvca('arm,14',16,'#888888')">
<img alt="17" src="arm/kev.jpg" style="width:110px" onClick="javascript:nvca('arm,17',16,'#888888')">
</center>
</DIV>



<div id="texturepack" style="top:0px;left:0px;z-index:100;position:absolute;width:100%;height:100%;background-color : #000;display:none;">
<div style="height:32px;width:100%;background-image:url(deg.png);color:#FFF;position:absolute;">
<img src="close.gif" style="cursor:pointer" onClick="this.offsetParent.offsetParent.style.display='none'" align="right" alt="Fermer la fenetre">
Текстура высоты :
<SELECT id="texturepack_height" onchange="texturepack_aff()">
<OPTION VALUE="0">ALL</OPTION>
<OPTION VALUE="256">256+</OPTION>
<OPTION VALUE="192">192</OPTION>
<OPTION VALUE="160">160</OPTION>
<OPTION VALUE="144">144</OPTION>
<OPTION VALUE="128">128 (Текстура высоты)</OPTION>
<OPTION VALUE="112">112</OPTION>
<OPTION VALUE="96">96</OPTION>
<OPTION VALUE="64">64</OPTION>
<OPTION VALUE="32">32-</OPTION>
</SELECT>
Pack :
<SELECT id="texturepack_pack" onchange="texturepack_aff()">
<OPTION VALUE="0">ALL</OPTION>
<OPTION VALUE="1">cs_assault</OPTION>
<OPTION VALUE="2">cs_dust</OPTION>
<OPTION VALUE="3">cs_office</OPTION>
<OPTION VALUE="4">de_aztec</OPTION>
<OPTION VALUE="5">cstrike</OPTION>
<OPTION VALUE="6">halflife</OPTION>
</SELECT>
Search a texture : <input id="texturepack_name" type="text" size="48" onkeyup="texturepack_aff()">
</div>

<div id="texturepack_cont" style="overflow:scroll;width:100%;height:100%;"><br/><br/><br/></div>
</div>


<script id="shader-fs" type="x-shader/x-fragment">
    #ifdef GL_ES
    precision highp float;
    #endif

    varying vec2 vTextureCoord;

    uniform sampler2D uSampler;

    void main(void) {
     //  gl_FragColor = texture2D(uSampler, vec2(vTextureCoord.s, vTextureCoord.t));
	    // vec4 color = texture2D(uSampler, vec2(vTextureCoord.s, vTextureCoord.t)) ;
	    vec4 color = texture2D(uSampler, vTextureCoord); ;
        if ( color.a < 0.1) discard ;
        gl_FragColor = color ;
    }
</script>

<script id="shader-vs" type="x-shader/x-vertex">
    attribute vec3 aVertexPosition;
    attribute vec2 aTextureCoord;

    uniform mat4 uMVMatrix;
    uniform mat4 uPMatrix;

    varying vec2 vTextureCoord;

    void main(void) {
        gl_Position = uPMatrix * uMVMatrix * vec4(aVertexPosition, 1.0);
        vTextureCoord = aTextureCoord;
    }
</script>
<canvas id="canvas3D" width=374px height=608px style="position:absolute;top:24px;left:0px;cursor:crosshair;"></canvas>

<div id="divdon" style="position:absolute;top:0px;right:0px;cursor:pointer;" onclick="window.open('paye.php?l=ru','popup_don','menubar=yes, status=yes, scrollbars=yes, menubar=yes,location=yes,resizable = yes, width=1024, height=600');">Вам нравится это сайт? Хотите большую карту? <img src="beer.gif"/></div>
<script language="JavaScript" type="text/javascript">
dg('mess').value="ciel,TrainYard,0\nsol,out_pave2,0\ntou,=0csSandWall,0\nenv,map1,0\n";
stemps();

setTimeout(function(){
	setInterval(function(){ envoi(); }, 120000);
	},1000);
</script>

</body>
</html>
