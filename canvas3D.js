window.requestAnimFrame = (function() {
    return window.requestAnimationFrame ||
        window.webkitRequestAnimationFrame ||
        window.mozRequestAnimationFrame ||
        window.oRequestAnimationFrame ||
        window.msRequestAnimationFrame ||
        function( /* function FrameRequestCallback */ callback, /* DOMElement Element */ element) {
            window.setTimeout(callback, 1000 / 30);
        };
})();

var gl;

function initGL(canvas) {


    try {
        gl = canvas.getContext("webgl") || canvas.getContext("experimental-webgl");

        gl.viewportWidth = canvas.width;
        gl.viewportHeight = canvas.height;
    } catch (e) {}

    if (!gl) {
        alert("Could not initialise WebGL (Need Firefox 4+), go back to level 3 !");
    }

}


function getShader(gl, id) {
    var shaderScript = document.getElementById(id);
    if (!shaderScript) {
        return null;
    }

    var str = "";
    var k = shaderScript.firstChild;
    while (k) {
        if (k.nodeType == 3) {
            str += k.textContent;
        }
        k = k.nextSibling;
    }

    var shader;
    if (shaderScript.type == "x-shader/x-fragment") {
        shader = gl.createShader(gl.FRAGMENT_SHADER);
    } else if (shaderScript.type == "x-shader/x-vertex") {
        shader = gl.createShader(gl.VERTEX_SHADER);
    } else {
        return null;
    }

    gl.shaderSource(shader, str);
    gl.compileShader(shader);

    if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS)) {
        alert(gl.getShaderInfoLog(shader));
        return null;
    }

    return shader;
}


var shaderProgram;

function initShaders() {
    var fragmentShader = getShader(gl, "shader-fs");
    var vertexShader = getShader(gl, "shader-vs");

    shaderProgram = gl.createProgram();
    gl.attachShader(shaderProgram, vertexShader);
    gl.attachShader(shaderProgram, fragmentShader);
    gl.linkProgram(shaderProgram);

    if (!gl.getProgramParameter(shaderProgram, gl.LINK_STATUS)) {
        alert("Could not initialise shaders");
    }

    gl.useProgram(shaderProgram);

    shaderProgram.vertexPositionAttribute = gl.getAttribLocation(shaderProgram, "aVertexPosition");
    gl.enableVertexAttribArray(shaderProgram.vertexPositionAttribute);

    shaderProgram.textureCoordAttribute = gl.getAttribLocation(shaderProgram, "aTextureCoord");
    gl.enableVertexAttribArray(shaderProgram.textureCoordAttribute);

    shaderProgram.pMatrixUniform = gl.getUniformLocation(shaderProgram, "uPMatrix");
    shaderProgram.mvMatrixUniform = gl.getUniformLocation(shaderProgram, "uMVMatrix");
    shaderProgram.samplerUniform = gl.getUniformLocation(shaderProgram, "uSampler");
}


function handleLoadedTexture(texture) {
    gl.pixelStorei(gl.UNPACK_FLIP_Y_WEBGL, true);
    gl.bindTexture(gl.TEXTURE_2D, texture);
    gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, texture.image);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
    gl.bindTexture(gl.TEXTURE_2D, null);
}


var TabTexture = new Array();

function initTexture(texture) {

    var tabtext
    tabtext = gl.createTexture();
    tabtext.image = new Image();
    tabtext.image.onload = function() {


        gl.bindTexture(gl.TEXTURE_2D, tabtext);

        if (!isPowerOfTwo(tabtext.image.width)) width = nextHighestPowerOfTwo(tabtext.image.width)
        else width = tabtext.image.width
        if (!isPowerOfTwo(tabtext.image.height)) height = nextHighestPowerOfTwo(tabtext.image.width);
        else height = tabtext.image.height


        var canvas = document.createElement("canvas");
        canvas.width = width
        canvas.height = height

        var ctx = canvas.getContext("2d");
        var img = new Image();
        img.src = texture;
        ctx.drawImage(img, 0, 0, width, height);

        gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, canvas);
        gl.generateMipmap(gl.TEXTURE_2D);
        gl.bindTexture(gl.TEXTURE_2D, null);
        refresh_3D_affich = 1 // image a reafficher sur texture fini de charger
    }

    tabtext.image.src = texture;
    TabTexture[texture] = tabtext;

}

function isPowerOfTwo(x) {
    return (x & (x - 1)) == 0;
}

function nextHighestPowerOfTwo(x) {
    --x;
    for (var i = 1; i < 32; i <<= 1) {
        x = x | x >> i;
    }
    return x + 1;
}

var mvMatrix = mat4.create();
var mvMatrixStack = [];
var pMatrix = mat4.create();

function mvPushMatrix() {
    var copy = mat4.create();
    mat4.set(mvMatrix, copy);
    mvMatrixStack.push(copy);
}

function mvPopMatrix() {
    if (mvMatrixStack.length == 0) {
        throw "Invalid popMatrix!";
    }
    mvMatrix = mvMatrixStack.pop();
}


function setMatrixUniforms() {
    gl.uniformMatrix4fv(shaderProgram.pMatrixUniform, false, pMatrix);
    gl.uniformMatrix4fv(shaderProgram.mvMatrixUniform, false, mvMatrix);
}


function degToRad(degrees) {
    return degrees * Math.PI / 180;
}



var currentlyPressedKeys = {};

function handleKeyDown(event) {

    if (event.keyCode == 32) {
        event.preventDefault();
    }

    if (dg('propmap').style.display == 'block') return true;
    if (dg('texturepack').style.display == 'block') return true;

    currentlyPressedKeys[event.keyCode] = true;


    var keypress = event.keyCode
    if (keypress == 37 || keypress == 39 || keypress == 38 || keypress == 40 || keypress == 33 || keypress == 34) {
        return false;
    }


}


function handleKeyUp(event) {
    currentlyPressedKeys[event.keyCode] = false;
}


var pitch = 0;
var pitchRate = 0;

var yaw = 90;
var yawRate = 0;

var xPos = 20;
var yPos = .6;
var zPos = 10;

var speed = 0;
var upspeed = 0
var crossspeed = 0

var move_up_down = 0;

function handleKeys() {
    if (currentlyPressedKeys[33]) {
        // Page Up
        pitchRate = 0.1;
    } else if (currentlyPressedKeys[34]) {
        // Page Down
        pitchRate = -0.1;
    } else {
        pitchRate = 0;
    }

    if (currentlyPressedKeys[37] || currentlyPressedKeys[65] || currentlyPressedKeys[81]) {
        // Left cursor key or A
        crossspeed = 0.01;
    } else if (currentlyPressedKeys[39] || currentlyPressedKeys[68]) {
        // Right cursor key or D
        crossspeed = -0.01;
    } else {
        crossspeed = 0;
    }

    if (currentlyPressedKeys[38] || currentlyPressedKeys[87] || currentlyPressedKeys[90]) {
        // Up cursor key or W
        speed = 0.02;
    } else if (currentlyPressedKeys[40] || currentlyPressedKeys[83]) {
        // Down cursor key
        speed = -0.02;
    } else {
        speed = 0;
    }

    if (currentlyPressedKeys[79]) {
        // Up cursor key or W
        upspeed = 0.01;
    } else if (currentlyPressedKeys[80]) {
        // Down cursor key
        upspeed = -0.01;
    } else {
        upspeed = 0;
    }

    if (currentlyPressedKeys[32]) {
        move_up_down = 0.01;
    } else if (currentlyPressedKeys[17]) {
        move_up_down = -0.01;
    } else {
        move_up_down = 0;
    }

}


var TabObj = new Array();
var TabSprite = new Array();

function handleLoadObject(NameObject, Data, Texture, Type, Center, rot) {

    if (Texture.indexOf('&') != -1) {
        var text = Texture.split('&')[0] + Texture.substr(Texture.length - 4, 4);
        Texture = text
    }

    var lines = Data.split("\n");
    var vertexCount = 0;
    var vertexPositions = [];
    var vertexTextureCoords = [];
    for (var i in lines) {
        var vals = lines[i].replace(/^\s+/, "").split(/\s+/);
        if (vals.length == 5 && vals[0] != "//") {
            // It is a line describing a vertex; get X, Y and Z first
            vertexPositions.push(parseFloat(vals[0]));
            vertexPositions.push(parseFloat(vals[1]));
            vertexPositions.push(parseFloat(vals[2]));

            // And then the texture coords
            vertexTextureCoords.push(parseFloat(vals[3]));
            vertexTextureCoords.push(parseFloat(vals[4]));

            vertexCount += 1;
        }
    }

    ObjVertexPositionBuffer = gl.createBuffer();
    gl.bindBuffer(gl.ARRAY_BUFFER, ObjVertexPositionBuffer);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array(vertexPositions), gl.STATIC_DRAW);
    ObjVertexPositionBuffer.itemSize = 3;
    ObjVertexPositionBuffer.numItems = vertexCount;

    ObjVertexTextureCoordBuffer = gl.createBuffer();
    gl.bindBuffer(gl.ARRAY_BUFFER, ObjVertexTextureCoordBuffer);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array(vertexTextureCoords), gl.STATIC_DRAW);
    ObjVertexTextureCoordBuffer.itemSize = 2;
    ObjVertexTextureCoordBuffer.numItems = vertexCount;

    if (Type == 'block') {
        TabObj[NameObject] = {
            ObjVertexPositionBuffer: ObjVertexPositionBuffer,
            ObjVertexTextureCoordBuffer: ObjVertexTextureCoordBuffer,
            texture: Texture,
            type: Type,
            center: Center,
            rot: rot,
        };
    } else if (Type == 'sprite') {
        var objexist = 0;
        var spriteobj = {
            NameObject: NameObject,
            ObjVertexPositionBuffer: ObjVertexPositionBuffer,
            ObjVertexTextureCoordBuffer: ObjVertexTextureCoordBuffer,
            texture: Texture,
            type: Type,
            center: Center
        }
        for (i = 0; i < TabSprite.length; i++) {
            if (TabSprite[i].NameObject == NameObject) {
                TabSprite[i] = spriteobj;
                objexist = 1
                break;
            }
        }
        if (!objexist) TabSprite.push(spriteobj);
    }
    // si texture pas charg�, on la charge
    if (!TabTexture[Texture]) {
        initTexture(Texture);
    }
}


function Unbloc(NameObject, texture, x, tx, y, ty, z, tz, blocktext, rot) {

    var reelty = (ty - y) / 100;

    x /= 100;
    tx /= 100;
    y /= 100;
    ty /= 100;
    z /= 100;
    tz /= 100;

    var y2 = ty;
    var z2 = z + tz;
    var x2 = x + tx;


    if (blocktext) // si c'est un cube
    {
        scalex = 1;
        scalez = 1;
        scaley = 1;
    } else {
        scalex = tz / 1.28;
        scaley = reelty / 1.28;
        scalez = tx / 1.28;
    }
    var center = {
        x: x + tx / 2,
        y: y + (reelty - y / 2),
        z: z + tz / 2
    };

    var cube_bas =
        x + "  " + y + " " + z + " 0.0 " + scalex + "\n" +
        x + "  " + y + " " + z2 + " 0.0 0.0\n " +
        x2 + "  " + y + " " + z2 + " " + scalez + " 0.0\n" +
        x + "  " + y + " " + z + " 0.0 " + scalex + "\n" +
        x2 + "  " + y + " " + z + " " + scalez + " " + scalex + "\n " +
        x2 + "  " + y + " " + z2 + " " + scalez + " 0.0\n";


    var cube_haut =
        x + " " + y2 + " " + z + " 0.0 " + scalex + "\n" +
        x + " " + y2 + " " + z2 + " 0.0 0.0\n " +
        x2 + " " + y2 + " " + z2 + " " + scalez + " 0.0\n" +
        x + " " + y2 + " " + z + " 0.0 " + scalex + "\n" +
        x2 + " " + y2 + " " + z + " " + scalez + " " + scalex + "\n " +
        x2 + " " + y2 + " " + z2 + " " + scalez + " 0.0\n";

    var cube_z =
        x + "  " + y2 + "  " + z + " 0.0 -" + scaley + "\n" +
        x + "  " + y + "  " + z + " 0.0 0.0\n" +
        x2 + "  " + y + "  " + z + " -" + scalez + " 0.0\n" +
        x + "  " + y2 + "  " + z + " 0.0 -" + scaley + "\n" +
        x2 + "  " + y2 + "  " + z + " -" + scalez + " -" + scaley + "\n" +
        x2 + "  " + y + "  " + z + " -" + scalez + " 0.0\n";

    var cube_z2 =
        x + "  " + y2 + "  " + z2 + " 0.0 -" + scaley + "\n" +
        x + "  " + y + "  " + z2 + " 0.0 0.0\n" +
        x2 + "  " + y + "  " + z2 + " " + scalez + " 0.0\n" +
        x + "  " + y2 + "  " + z2 + " 0.0 -" + scaley + "\n" +
        x2 + "  " + y2 + "  " + z2 + " " + scalez + " -" + scaley + "\n" +
        x2 + "  " + y + "  " + z2 + " " + scalez + " 0.0\n";

    var cube_x =
        x + " " + y2 + "  " + z + " 0.0  -" + scaley + "\n" +
        x + " " + y + "   " + z + " 0.0 0.0\n" +
        x + " " + y + "  " + z2 + " " + scalex + " 0.0\n" +
        x + " " + y2 + "  " + z + " 0.0  -" + scaley + "\n" +
        x + " " + y2 + "  " + z2 + " " + scalex + "  -" + scaley + "\n" +
        x + " " + y + "   " + z2 + " " + scalex + " 0.0\n";

    var cube_x2 =
        x2 + " " + y2 + " " + z + " 0.0  -" + scaley + "\n" +
        x2 + " " + y + " " + z + " 0.0 0.0\n" +
        x2 + " " + y + " " + z2 + " -" + scalex + " 0.0\n" +
        x2 + " " + y2 + " " + z + " 0.0  -" + scaley + "\n" +
        x2 + " " + y2 + " " + z2 + " -" + scalex + "  -" + scaley + "\n" +
        x2 + " " + y + " " + z2 + " -" + scalex + " 0.0\n";

    handleLoadObject(NameObject, cube_bas + cube_haut + cube_z + cube_z2 + cube_x + cube_x2, texture, 'block', center, rot)
}

function spriteTEST(NameObject, texture, x, tx, y, ty, z, tz) {

    x /= 100;
    tx /= 100;
    y /= 100;
    ty /= 100;
    z /= 100;
    tz /= 100;
    var center = {
        x: x + tx / 2,
        y: y + (ty - y / 2),
        z: z + tz / 2
    };
    x = 0;
    z = -tz / 2;

    var y2 = ty;
    var z2 = z + tz;


    var face =
        x + " " + y2 + "  " + z + " 0.0  -1\n" +
        x + " " + y + "   " + z + " 0.0 0.0\n" +
        x + " " + y + "  " + z2 + " -1 0.0\n" +
        x + " " + y2 + "  " + z + " 0.0  -1\n" +
        x + " " + y2 + "  " + z2 + " -1  -1\n" +
        x + " " + y + "   " + z2 + " -1 0.0\n";

    handleLoadObject(NameObject, face, texture, 'sprite', center)
}

function drawScene() {


    gl.viewport(0, 0, gl.viewportWidth, gl.viewportHeight);
    gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);

    if (!TabObj['sol']) {
        return;
    }

    mat4.perspective(45, gl.viewportWidth / gl.viewportHeight, 0.1, 100.0, pMatrix);

    mat4.identity(mvMatrix);

    mat4.rotate(mvMatrix, degToRad(-pitch), [1, 0, 0]);
    mat4.rotate(mvMatrix, degToRad(-yaw), [0, 1, 0]);
    mat4.translate(mvMatrix, [-xPos, -yPos, -zPos]);

    for (obj in TabObj) {
        mvPushMatrix();

        if (TabObj[obj].rot) {

            var movex = TabObj[obj].rot.centerx
            var movez = TabObj[obj].rot.centerz

            mat4.translate(mvMatrix, [movex, 0, movez]);
            mat4.rotate(mvMatrix, degToRad(TabObj[obj].rot.deg), [0, 1, 0]);
            mat4.translate(mvMatrix, [-movex, 0, -movez]);
        }

        gl.activeTexture(gl.TEXTURE0);
        gl.bindTexture(gl.TEXTURE_2D, TabTexture[TabObj[obj].texture]);
        gl.uniform1i(shaderProgram.samplerUniform, 0);

        gl.bindBuffer(gl.ARRAY_BUFFER, TabObj[obj].ObjVertexTextureCoordBuffer);
        gl.vertexAttribPointer(shaderProgram.textureCoordAttribute, TabObj[obj].ObjVertexTextureCoordBuffer.itemSize, gl.FLOAT, false, 0, 0);

        gl.bindBuffer(gl.ARRAY_BUFFER, TabObj[obj].ObjVertexPositionBuffer);
        gl.vertexAttribPointer(shaderProgram.vertexPositionAttribute, TabObj[obj].ObjVertexPositionBuffer.itemSize, gl.FLOAT, false, 0, 0);

        setMatrixUniforms();
        gl.drawArrays(gl.TRIANGLES, 0, TabObj[obj].ObjVertexPositionBuffer.numItems);

        mvPopMatrix();
    }

    // tri des sprite du dernier au premier
    //	TabSprite.sort(TriSprite)

    for (obj in TabSprite) {

        mvPushMatrix();
        var angleRadian = Math.atan2(TabSprite[obj].center.x - xPos, TabSprite[obj].center.z - zPos) + 14.325;

        mat4.translate(mvMatrix, [TabSprite[obj].center.x, 0, TabSprite[obj].center.z]);
        mat4.rotate(mvMatrix, angleRadian, [0, 1, 0]);

        gl.activeTexture(gl.TEXTURE0);
        gl.bindTexture(gl.TEXTURE_2D, TabTexture[TabSprite[obj].texture]);
        gl.uniform1i(shaderProgram.samplerUniform, 0);

        gl.bindBuffer(gl.ARRAY_BUFFER, TabSprite[obj].ObjVertexTextureCoordBuffer);


        gl.vertexAttribPointer(shaderProgram.textureCoordAttribute, TabSprite[obj].ObjVertexTextureCoordBuffer.itemSize, gl.FLOAT, false, 0, 0);

        gl.bindBuffer(gl.ARRAY_BUFFER, TabSprite[obj].ObjVertexPositionBuffer);
        gl.vertexAttribPointer(shaderProgram.vertexPositionAttribute, TabSprite[obj].ObjVertexPositionBuffer.itemSize, gl.FLOAT, false, 0, 0);

        setMatrixUniforms();
        gl.drawArrays(gl.TRIANGLES, 0, TabSprite[obj].ObjVertexPositionBuffer.numItems);
        mvPopMatrix();
    }

}

function TriSprite(p1, p2) {
    return ((Math.abs(xPos - p1.center.x) + Math.abs(zPos - p1.center.z)) < (Math.abs(xPos - p2.center.x) + Math.abs(zPos - p2.center.z))) ? 1 : -1;
}

function radToDeg(rad) {
    return rad * 180 / Math.PI
}


var lastTime = 0;

function animate() {
    var timeNow = new Date().getTime();
    if (lastTime != 0) {
        var elapsed = timeNow - lastTime;

        if (elapsed > 50) elapsed = 50;

        if (speed != 0) {
            xPos -= Math.sin(degToRad(yaw)) * speed * elapsed;
            zPos -= Math.cos(degToRad(yaw)) * speed * elapsed;
            yPos += Math.sin(degToRad(pitch)) * speed * elapsed;
            refresh_3D_affich = 1
        }


        if (crossspeed != 0) {
            xPos -= Math.sin(degToRad(yaw + 90)) * crossspeed * elapsed;
            zPos -= Math.cos(degToRad(yaw + 90)) * crossspeed * elapsed;
            refresh_3D_affich = 1
        }

        if (upspeed != 0) {
            yPos -= upspeed * elapsed;
            refresh_3D_affich = 1
        }
        if (yawRate != 0) {
            refresh_3D_affich = 1
            yaw += yawRate * elapsed;
        }
        if (pitchRate != 0) {
            refresh_3D_affich = 1
            pitch += pitchRate * elapsed;
        }

        if (move_up_down != 0) {
            refresh_3D_affich = 1
            yPos += move_up_down * elapsed
        }

    }
    lastTime = timeNow;
}

var refresh_3D_affich = 1;

function tick() {
    requestAnimFrame(tick);
    handleKeys();
    animate();
    if (refresh_3D_affich) {
        //	var CALCtimeNow = new Date().getTime();
        drawScene();
        refresh_3D_affich = 0;
        //	dg('divdon').innerHTML=new Date().getTime()-CALCtimeNow;
    }

}



function webGLStart() {
    var canvas = document.getElementById("canvas3D");
    initGL(canvas);
    initShaders();
    gl.clearColor(0.0, 0.0, 0.0, 1.0);
    gl.enable(gl.DEPTH_TEST);
    //    gl.enable(gl.DEPTH_TEST_ALPHA_TEST);

    //	gl.enable(gl.GL_ALPHA_TEST);
    //	gl.AlphaTest(gl.GREATER, 0.1);
    gl.enable(gl.BLEND); // active gif transparent
    gl.blendFunc(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA); // active gif transparent

    document.onkeydown = handleKeyDown;
    document.onkeyup = handleKeyUp;
    makeskybox();
    tick();
    mess2_3D()
}

oldmess2_3D = ''

function mess2_3D() {
    var bla = dg("mess").value;
    if (bla == oldmess2_3D) return
    // A OPTIMISER : ON VIDE LE TABLEAU
    TabSprite = []

    var tabelem = bla.split("\n");

    var nbelem = tabelem.length;

    for (var i = 0; i < nbelem; i++) {
        mess2_3D_obj(tabelem[i])
    }
    oldmess2_3D = bla;
}

function mess2_3D_obj(obj) {
    var lelem = obj.split(',');
    var nomobj = lelem[0];
    var type = lelem[1];

    if (!lelem[6]) lelem[6] = 1;
    if (!lelem[7]) lelem[7] = 1;

    lelem[3] = parseInt(lelem[3])
    lelem[4] = parseInt(lelem[4])
    lelem[5] = parseInt(lelem[5])
    lelem[6] = parseInt(lelem[6])
    lelem[7] = parseInt(lelem[7])
    var eta = Math.floor(lelem[7] / 10) * 144;
    if (lelem[0] == 'env') {
        if (lelem[1] == 'map3' || lelem[1] == 'map2') {
            mess2_3D_suppnom('skyboxtop');
            mess2_3D_suppnom('skyboxfront');
            mess2_3D_suppnom('skyboxback');
            mess2_3D_suppnom('skyboxleft');
            mess2_3D_suppnom('skyboxright');
            mess2_3D_suppnom('skyboxbottom');
            if (lelem[1] == 'map3') mess2_3D_suppnom('tou')
        }
    }
    if (lelem[0] == 'sol') {
        var bla = dg("mess").value;
        if (bla.indexOf('env,supermap1,0') != -1) Unbloc('sol', "texture/t/" + lelem[1] + ".jpg", 32, 3840, -16, 0, 32, 2240, 0)
        else Unbloc('sol', "texture/t/" + lelem[1] + ".jpg", 32, 2560, -16, 0, 32, 1120, 0)
    } else if (lelem[0] == 'tou') {
        var bla = dg("mess").value;
        if (bla.indexOf('env,map1,0') != -1 || bla.indexOf('env,map2,0') != -1 || bla.indexOf('env,supermap1,0') != -1) {
            if (bla.indexOf('env,map2,0') != -1)
                var hmur = 336;
            else
                var hmur = 144;

            var tmapx = 2560,
                tmapy = 1120;
            if (bla.indexOf('env,supermap1,0') != -1) {
                tmapx = 3840, tmapy = 2240
            }

            Unbloc('tou', "texture/t/" + lelem[1] + ".jpg", 32, tmapx, 0, hmur, 31, 1, 0)
            Unbloc('tou-1', "texture/t/" + lelem[1] + ".jpg", 32, tmapx, 0, hmur, tmapy + 32, 1, 0)
            Unbloc('tou-2', "texture/t/" + lelem[1] + ".jpg", 31, 1, 0, hmur, 32, tmapy, 0)
            Unbloc('tou-3', "texture/t/" + lelem[1] + ".jpg", tmapx + 32, 1, 0, hmur, 32, tmapy, 0)
        }
        if (bla.indexOf('env,map2,0') != -1) {
            Unbloc('toumap2', "texture/t/" + lelem[1] + ".jpg", 32, 2560, 336, 336 + 128, 31, 128, 0)
            Unbloc('toumap2-1', "texture/t/" + lelem[1] + ".jpg", 32, 2560, 336, 336 + 128, 1120 - 128 + 32, 128, 0)
            Unbloc('toumap2-2', "texture/t/" + lelem[1] + ".jpg", 31, 128, 336, 336 + 128, 32, 1120, 0)
            Unbloc('toumap2-3', "texture/t/" + lelem[1] + ".jpg", 2560 - 128 + 32, 128, 336, 336 + 128, 32, 1120, 0)

            Unbloc('toumap2-4', "texture/t/crete4_wall01c.jpg", 96, 2432, 208, 224, 32, 64, 0)
            Unbloc('toumap2-5', "texture/t/crete4_wall01c.jpg", 96, 2432, 208, 224, 1088, 64, 0)
            Unbloc('toumap2-6', "texture/t/crete4_wall01c.jpg", 32, 64, 208, 224, 32, 1120, 0)
            Unbloc('toumap2-7', "texture/t/crete4_wall01c.jpg", 2528, 64, 208, 224, 32, 1120, 0)
            Unbloc('toumap2-8', 'texture/obj/ladder3d.png', 4, 32, 0, 240, 464, 32, 1)
            Unbloc('toumap2-9', 'texture/obj/ladder3d.png', 2588, 32, 0, 240, 680, 32, 1)
        } else mess2_3D_suppnom('toumap2')
    } else if (lelem[0] == 'ciel') {
        var bla = dg("mess").value;
        if (bla.indexOf('env,map3,0') == -1)
            makeskybox(lelem[1])
    } else if (type == 'mur') {
        var bas, haut;
        if (lelem[8]) {
            var size = lelem[8].split('-')
            bas = parseInt(size[0])
            haut = parseInt(size[1])
        } else if (lelem[2].indexOf("plaf") != -1) {
            bas = 128;
            haut = 144;
            eta -= 144;
        } else if (lelem[2].indexOf("AzTrim") != -1) {
            bas = 0;
            haut = 32;
        } else {
            bas = 0;
            haut = 128;
        }

        bas = eta + bas
        haut = eta + haut

        if (lelem[2].indexOf("plaf-") != -1) // mur avec differente texture
        {
            var textplaf = lelem[2].split('-');
            var ttop = textplaf[1];
            var tceil = textplaf[2];
            var bord = textplaf[3];

            if (!bord) bord = ttop;
            if (!tceil) tceil = ttop;
            Unbloc(nomobj, "texture/t/" + bord + ".jpg", lelem[3], lelem[5], bas + .1, haut - .1, lelem[4], lelem[6], 0) //bloc normal
            Unbloc(nomobj + '-1', "texture/t/" + ttop + ".jpg", lelem[3], lelem[5], haut - .1, haut, lelem[4], lelem[6], 0) //bloc top
            Unbloc(nomobj + '-2', "texture/t/" + tceil + ".jpg", lelem[3], lelem[5], bas, bas + .1, lelem[4], lelem[6], 0) //bloc ceil
        } else {
            Unbloc(nomobj, "texture/t/" + lelem[2] + ".jpg", lelem[3], lelem[5], bas, haut, lelem[4], lelem[6], 0)
        }
    } else if (type == 'caisse') {
        bas = eta;
        haut = bas + lelem[5];
        Unbloc(nomobj, "texture/t/" + lelem[2] + ".jpg", lelem[3], lelem[5], bas, haut, lelem[4], lelem[5], 1)
    } else if (type == 'obj') {
        var objsplit = lelem[2].split('.');
        var typeobj = objsplit[0];
        var tx = parseInt(objsplit[2]);
        var tz = parseInt(objsplit[3]);
        var rot = parseInt(objsplit[4]);


        if (rot)
            var rotobj = {
                deg: rot,
                centerx: lelem[3] / 100 + tx / 100 / 2,
                centerz: lelem[4] / 100 + tx / 100 / 2
            }
        bas = eta;
        if (typeobj == "cexplo") {
            haut = bas + 64;
            Unbloc(nomobj, 'texture/obj/bcrate09a.png', lelem[3], lelem[5], bas, haut, lelem[4], lelem[5], 1)
        } else if (typeobj == "ech") {
            haut = bas + 128;
            Unbloc(nomobj, 'texture/obj/ladder3d.png', lelem[3], lelem[5], bas - 16, haut, lelem[4], lelem[5], 1)
        } else if (typeobj == "otage") {
            haut = bas + 64;
            spriteTEST(nomobj, 'texture/obj/hostage3d.gif', lelem[3], 48, eta, eta + 64, lelem[4], 48)
        } else if (typeobj == "bomb" || typeobj == "buyct" || typeobj == "buyt" || typeobj == "brescue") {
            haut = bas + 128;
            Unbloc(nomobj, 'texture/obj/' + typeobj + '3D.png', lelem[3], lelem[5], bas, haut, lelem[4], lelem[6], 1)
        } else if (typeobj == "tel1in" || typeobj == "tel2in" || typeobj == "tel1out" || typeobj == "tel2out") {
            bas += 16
            haut = bas + 48;
            spriteTEST(nomobj, 'texture/obj/' + typeobj + '.png', lelem[3], 48, bas, haut, lelem[4], 48)
        } else if (typeobj == "perso1") {
            haut = bas + 128;
            Unbloc(nomobj, linktextperso, lelem[3], 128, bas, haut, lelem[4] - 1, 18, 1)
        } else if (typeobj == "lamp1") {
            bas += 120
            haut = bas + 8;
            Unbloc(nomobj, 'texture/obj/~light3c.png', lelem[3], 64, bas, haut, lelem[4], 16, 1)
        } else if (typeobj == "bpisc") {
            haut = bas + 32;
            Unbloc(nomobj, 'texture/obj/bpisc.png', lelem[3], lelem[5], bas, haut, lelem[4], lelem[6], 0)
        } else if (typeobj == "tonn") {
            haut = bas + 48;

            Unbloc(nomobj, 'texture/vrml/nwbarrel.jpg', lelem[3] + 20, 8, bas, haut, lelem[4], lelem[6], 1)
            Unbloc(nomobj + "-1", 'texture/vrml/nwbarrel.jpg', lelem[3], lelem[5], bas, haut, lelem[4] + 20, 8, 1)
            Unbloc(nomobj + "-2", 'texture/vrml/nwbarrel.jpg', lelem[3] + 8, 34, bas, haut, lelem[4] + 8, 34, 1)

            Unbloc(nomobj + "-3", 'texture/vrml/nwbarrel.jpg', lelem[3] + 11, 25, bas, haut, lelem[4] + 3, 41, 1)
            Unbloc(nomobj + "-4", 'texture/vrml/nwbarrel.jpg', lelem[3] + 3, 44, bas, haut, lelem[4] + 14, 20, 1)
        } else if (typeobj == "esca") {
            var march = 0;
            lelem[3] += 16
            lelem[4] += 80
            if (rotobj) {
                rotobj.centerx -= .02
                rotobj.centerz -= .02
            }
            Unbloc(nomobj, 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 16 + march * 16, lelem[4], 64, 1, rotobj);
            march++;
            Unbloc(nomobj + "-" + march, 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 16 + march * 16, lelem[4], 64, 1, rotobj);
            march++;
            Unbloc(nomobj + "-" + march, 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 16 + march * 16, lelem[4], 64, 1, rotobj);
            march++;
            Unbloc(nomobj + "-" + march, 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 16 + march * 16, lelem[4], 64, 1, rotobj);
            march++;
            Unbloc(nomobj + "-" + march, 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 16 + march * 16, lelem[4], 64, 1, rotobj);
            march++;
            Unbloc(nomobj + "-" + march, 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 16 + march * 16, lelem[4], 64, 1, rotobj);
            march++;
            Unbloc(nomobj + "-" + march, 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 16 + march * 16, lelem[4], 64, 1, rotobj);
            march++;
            Unbloc(nomobj + "-" + march, 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 16 + march * 16, lelem[4], 64, 1, rotobj);
            march++;
        } else if (typeobj == "gpasg") {
            lelem[3] += 16
            lelem[4] += 96

            Unbloc(nomobj, 'texture/t/jbRockA.jpg', lelem[3], 16, bas, bas + 140, lelem[4], 64, 0, rotobj);
            Unbloc(nomobj + "-" + 1, 'texture/t/jbRockA.jpg', lelem[3] + 208, 16, bas, bas + 140, lelem[4], 64, 0, rotobj);
            Unbloc(nomobj + "-" + 2, 'texture/t/jbRockA.jpg', lelem[3], 224, bas + 140, bas + 144, lelem[4], 64, 0, rotobj);

        } else if (typeobj == "esca1") {
            var march = 0;
            Unbloc(nomobj, 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 16 + march * 16, lelem[4], 64, 1);
            march++;
            Unbloc(nomobj + "-" + march, 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 16 + march * 16, lelem[4], 64, 1);
            march++;
            Unbloc(nomobj + "-" + march, 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 16 + march * 16, lelem[4], 64, 1);
            march++;
            Unbloc(nomobj + "-" + march, 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 16 + march * 16, lelem[4], 64, 1);
            march++;
            Unbloc(nomobj + "-" + march, 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 16 + march * 16, lelem[4], 64, 1);
            march++;
            Unbloc(nomobj + "-" + march, 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 16 + march * 16, lelem[4], 64, 1);
            march++;
            Unbloc(nomobj + "-" + march, 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 16 + march * 16, lelem[4], 64, 1);
            march++;
            Unbloc(nomobj + "-" + march, 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 16 + march * 16, lelem[4], 64, 1);
            march++;
        } else if (typeobj == "esca2") {
            var march = 7;
            Unbloc(nomobj, 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 128 - march * 16, lelem[4], 64, 1);
            march--
            Unbloc(nomobj + "-" + (march + 1), 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 128 - march * 16, lelem[4], 64, 1);
            march--
            Unbloc(nomobj + "-" + (march + 1), 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 128 - march * 16, lelem[4], 64, 1);
            march--
            Unbloc(nomobj + "-" + (march + 1), 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 128 - march * 16, lelem[4], 64, 1);
            march--
            Unbloc(nomobj + "-" + (march + 1), 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 128 - march * 16, lelem[4], 64, 1);
            march--
            Unbloc(nomobj + "-" + (march + 1), 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 128 - march * 16, lelem[4], 64, 1);
            march--
            Unbloc(nomobj + "-" + (march + 1), 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 128 - march * 16, lelem[4], 64, 1);
            march--
            Unbloc(nomobj + "-" + (march + 1), 'texture/vrml/esca.jpg', lelem[3] + march * 24, 24, bas, bas + 128 - march * 16, lelem[4], 64, 1);
            march--
        } else if (typeobj == "bpisc2" || typeobj == "bglas" || typeobj == "bglas2") {
            haut = bas + 128;
            if (typeobj == "bglas") typeobj = "glassblue2"
            else if (typeobj == "bglas2") typeobj = "bglassblue2"
            Unbloc(nomobj, 'texture/obj/' + typeobj + '.png', lelem[3], lelem[5], bas, haut, lelem[4], lelem[6], 0)
        } else if (typeobj.indexOf("por") != -1) {
            var xx = 0,
                yy = 0,
                dyy, dxx;
            haut = bas + 96;
            if (typeobj == "por1") {
                xx = 64;
                dxx = 4;
                dyy = 64;
            } else if (typeobj == "por2") {
                yy = 64;
                dxx = 64;
                dyy = 4;
            } else if (typeobj == "por3") {
                xx = 64;
                dxx = 4;
                dyy = 64;
            } else if (typeobj == "por4") {
                yy = 64;
                dxx = 64;
                dyy = 4;
            }
            Unbloc(nomobj, 'texture/t/c1a3secdr02.jpg', lelem[3] + xx, dxx, bas, haut, lelem[4] + yy, dyy, 1)
        }
        /*
		if (typeobj=="tdist1"||typeobj=="tdist2"||typeobj=="tdist3")
			{

			haut=bas+96;
			Unbloc(nomobj,'texture/obj/'+typeobj+'f.png',lelem[3],tx,bas,haut,lelem[4],tz)
			}
			*/
        else if (typeobj.indexOf("toi") != -1) // bloc inconnu
        {
            haut = bas + 128;
            Unbloc(nomobj, 'texture/obj/objet.png', lelem[3], lelem[5], bas, haut, lelem[4], lelem[6], 1)
        } else // bloc inconnu
        {
            haut = bas + 128;
            Unbloc(nomobj, 'texture/obj/objet.png', lelem[3], lelem[5], bas, haut, lelem[4], lelem[5], 1)
        }
    } else if (type == 'count') {
        eta = Math.floor(lelem[6] / 10) * 144;
        lelem[2] = parseInt(lelem[2])
        spriteTEST(nomobj, 'gign.gif', lelem[2], 48, eta, eta + 64, lelem[3], 48)
    } else if (type == 'terro') {
        eta = Math.floor(lelem[6] / 10) * 144;
        lelem[2] = parseInt(lelem[2])
        spriteTEST(nomobj, 'guerilla.gif', lelem[2], 48, eta, eta + 64, lelem[3], 48)
    }

    refresh_3D_affich = 1
}

function mess2_3D_supp(nomelem) {
    mess2_3D_suppnom(nomelem)
    refresh_3D_affich = 1
}

function mess2_3D_suppnom(nomelem) {
    delete TabObj[nomelem];
    var i = 1;
    while (TabObj[nomelem + '-' + i]) {
        delete TabObj[nomelem + '-' + i];
        i++;
    }
    delete TabSprite[nomelem];
}

function deleteTOUT3D() {
    for (obj in TabObj) {
        delete TabObj[obj];
    }
    for (obj in TabSprite) {
        delete TabSprite[obj];
    }
}

canvas_lastMouseX = 0;
canvas_lastMouseY = 0;

function canvas_handleMouseMove(event) {

    var newX = event.clientX;
    var newY = event.clientY;

    var deltaX = newX - canvas_lastMouseX;
    var deltaY = newY - canvas_lastMouseY;

    yaw -= deltaX / 2
    pitch -= deltaY / 2

    canvas_lastMouseX = newX
    canvas_lastMouseY = newY;
    refresh_3D_affich = 1
}



function makeskybox(nomsky) {
    if (!nomsky) nomsky = "TrainYard";
    x = -10
    tx = 70
    y = -10
    ty = 30
    z = -10
    tz = 40

    var y2 = ty;
    var z2 = z + tz;
    var x2 = x + tx;

    scalex = 1;
    scalez = 1;

    var center = {};

    var cube_bas =
        (x - .1) + "  " + (y + .1) + " " + (z - .1) + " 0.0 " + scalex + "\n" +
        (x - .1) + "  " + (y + .1) + " " + (z2 + .1) + " 0.0 0.0\n " +
        x2 + "  " + (y + .1) + " " + (z2 + .1) + " -" + scalez + " 0.0\n" +
        (x - .1) + "  " + (y + .1) + " " + (z - .1) + " 0.0 " + scalex + "\n" +
        x2 + "  " + (y + .1) + " " + (z - .1) + " -" + scalez + " " + scalex + "\n " +
        x2 + "  " + (y + .1) + " " + (z2 + .1) + " -" + scalez + " 0.0\n";
    handleLoadObject('skyboxbottom', cube_bas, 'texture/ciel/3D/' + nomsky + 'dn.jpg', 'block', center)
    var cube_x2 =
        x2 + " " + (y2 + .1) + " " + (z - .1) + " 0.0  -1\n" +
        x2 + " " + y + " " + (z - .1) + " 0.0 0.0\n" +
        x2 + " " + y + " " + z2 + " " + scalex + " 0.0\n" +
        x2 + " " + (y2 + .1) + " " + (z - .1) + " 0.0  -1\n" +
        x2 + " " + (y2 + .1) + " " + z2 + " " + scalex + "  -1\n" +
        x2 + " " + y + " " + z2 + " " + scalex + " 0.0\n";

    handleLoadObject('skyboxright', cube_x2, 'texture/ciel/3D/' + nomsky + 'bk.jpg', 'block', center)
    var cube_x =
        x + " " + (y2 + .1) + "  " + (z - .1) + " 0.0  -1\n" +
        x + " " + y + "   " + (z - .1) + " 0.0 0.0\n" +
        x + " " + y + "  " + z2 + " -" + scalex + " 0.0\n" +
        x + " " + (y2 + .1) + "  " + (z - .1) + " 0.0  -1\n" +
        x + " " + (y2 + .1) + "  " + z2 + " -" + scalex + "  -1\n" +
        x + " " + y + "   " + z2 + " -" + scalex + " 0.0\n";

    handleLoadObject('skyboxleft', cube_x, 'texture/ciel/3D/' + nomsky + 'ft.jpg', 'block', center)
    var cube_z2 =
        (x - .1) + "  " + (y2 + .1) + "  " + z2 + " 0.0 -1.0\n" +
        (x - .1) + "  " + y + "  " + z2 + " 0.0 0.0\n" +
        (x2 + .1) + "  " + y + "  " + z2 + " -" + scalez + " 0.0\n" +
        (x - .1) + "  " + (y2 + .1) + "  " + z2 + " 0.0 -1.0\n" +
        (x2 + .1) + "  " + (y2 + .1) + "  " + z2 + " -" + scalez + " -1.0\n" +
        (x2 + .1) + "  " + y + "  " + z2 + " -" + scalez + " 0.0\n";

    handleLoadObject('skyboxback', cube_z2, 'texture/ciel/3D/' + nomsky + 'rt.jpg', 'block', center)
    var cube_z =
        (x - .1) + "  " + (y2 + .1) + "  " + z + " 0.0 -1.0\n" +
        (x - .1) + "  " + y + "  " + z + " 0.0 0.0\n" +
        (x2 + .1) + "  " + y + "  " + z + " " + scalez + " 0.0\n" +
        (x - .1) + "  " + (y2 + .1) + "  " + z + " 0.0 -1.0\n" +
        (x2 + .1) + "  " + (y2 + .1) + "  " + z + " " + scalez + " -1.0\n" +
        (x2 + .1) + "  " + y + "  " + z + " " + scalez + " 0.0\n";

    handleLoadObject('skyboxfront', cube_z, 'texture/ciel/3D/' + nomsky + 'lf.jpg', 'block', center)
    var cube_haut =
        (x - .1) + " " + y2 + " " + (z - .1) + " 0.0 -" + scalex + "\n" +
        (x - .1) + " " + y2 + " " + (z2 + .1) + " 0.0 0.0\n " +
        (x2 + .1) + " " + y2 + " " + (z2 + .1) + " -" + scalez + " 0.0\n" +
        (x - .1) + " " + y2 + " " + (z - .1) + " 0.0 -" + scalex + "\n" +
        (x2 + .1) + " " + y2 + " " + (z - .1) + " -" + scalez + " -" + scalex + "\n " +
        (x2 + .1) + " " + y2 + " " + (z2 + .1) + " -" + scalez + " 0.0\n";

    handleLoadObject('skyboxtop', cube_haut, 'texture/ciel/3D/' + nomsky + 'up.jpg', 'block', center)
}