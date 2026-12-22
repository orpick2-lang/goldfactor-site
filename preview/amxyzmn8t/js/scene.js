/* Depth scenes. A sharp photo plus its depth map become a space the camera moves through:
   it answers the pointer, drifts on its own, and dollies forward with the scroll. WebGL2, no library. */
(function () {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches || (navigator.connection || {}).saveData) return;
  var small = matchMedia('(max-width: 980px)').matches, dbg = document.documentElement.hasAttribute('data-force-gl');
  var VS = '#version 300 es\nin vec2 p;out vec2 v;void main(){v=p*.5+.5;gl_Position=vec4(p,0,1);}';
  var FS = '#version 300 es\nprecision highp float;in vec2 v;out vec4 o;uniform sampler2D I,D;uniform vec2 fit,pos,m,px;uniform float t,dolly,air;' +
    'float h(vec2 p){return fract(sin(dot(p,vec2(41.3,289.1)))*43758.5);}' +
    'float n(vec2 p){vec2 i=floor(p),f=fract(p);f=f*f*(3.-2.*f);return mix(mix(h(i),h(i+vec2(1,0)),f.x),mix(h(i+vec2(0,1)),h(i+1.),f.x),f.y);}' +
    'void main(){vec2 u=vec2(v.x,1.-v.y);u=(u-.5)*fit*.95+.5+(1.-fit)*(pos-.5);vec2 q=u;' +
    /* walk toward the point this pixel would show from the moved camera */
    'for(int i=0;i<5;i++){float d=texture(D,q).r;vec2 k=(u-vec2(.5,.42))/(1.+dolly*(.36+d))+vec2(.5,.42);q=mix(q,k-m*(d-.45),.75);}' +
    'vec3 c=texture(I,q).rgb;' +
    /* leaves move, people do not */
    '\n#ifdef AIR\n{float g=smoothstep(.015,.09,c.g-max(c.r,c.b));vec2 w=vec2(n(q*7.+t*.35)-.5,n(q*9.-t*.3+7.)-.5)+.5*vec2(n(q*26.+t*.9)-.5,0.);c=texture(I,q+w*.0042*g*air).rgb;' +
    'float far=1.-smoothstep(.1,.6,texture(D,q).r);float ray=n(vec2((q.x+q.y*.45)*9.-t*.05,t*.07))*n(vec2((q.x+q.y*.45)*23.+t*.03,3.));c+=vec3(1.,.93,.7)*ray*far*.2*air*smoothstep(.9,.05,q.y)*(.35+dot(c,vec3(.33)));' +
    'for(int l=0;l<3;l++){float z=5.+float(l)*4.;vec2 a=v*vec2(px.x/px.y,1.)*z+vec2(t*.05*float(l+1),-t*.035*float(l+1))+m*float(3-l)*9.;vec2 i=floor(a);float r=h(i+float(l)*17.);vec2 f=fract(a)-.5-.32*vec2(sin(t*.4+r*40.),cos(t*.3+r*20.));' +
    'c+=vec3(1.,.9,.62)*step(.8,r)*smoothstep(.03+.02*r,0.,length(f))*(.35+.35*sin(t*(.6+r)+r*30.))*air;}}\n#endif\n' +
    'o=vec4(c,1.);}';

  function Scene(box) {
    var img = box.querySelector('img'), cv = document.createElement('canvas'), gl = cv.getContext('webgl2', { alpha: false, antialias: false, failIfMajorPerformanceCaveat: !dbg, powerPreference: 'high-performance' });
    if (!gl) return null;
    /* drawn by the processor instead of a graphics card: the still photo is the better experience */
    var info = gl.getExtension('WEBGL_debug_renderer_info');
    if (!dbg && /llvmpipe|swiftshader|software|basic render/i.test(String(gl.getParameter(info ? info.UNMASKED_RENDERER_WEBGL : gl.RENDERER)))) return null;
    var air = +(box.dataset.air || 0), depth = new Image(), run = false, held = false, seen = false, dead = false, m = [0, 0], g = [0, 0], idle = 1, dz = 0, t0 = performance.now(), last = 0, cost = 0, count = 0;
    var P = gl.createProgram(), U = {};
    [[gl.VERTEX_SHADER, VS], [gl.FRAGMENT_SHADER, FS]].forEach(function (s) { var x = gl.createShader(s[0]); gl.shaderSource(x, air ? s[1].replace('precision', '#define AIR\nprecision') : s[1]); gl.compileShader(x); gl.attachShader(P, x); });
    function tex(unit, src, mip) {
      gl.activeTexture(gl.TEXTURE0 + unit); gl.bindTexture(gl.TEXTURE_2D, gl.createTexture());
      gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, src);
      gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.MIRRORED_REPEAT); gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.MIRRORED_REPEAT);
      gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
    }
    function size() {
      var w = box.clientWidth, h = box.clientHeight, k = Math.min(devicePixelRatio || 1, small ? 1.6 : 2, 2560 / w);
      if (!w || !h) return;
      cv.width = Math.round(w * k); cv.height = Math.round(h * k); gl.viewport(0, 0, cv.width, cv.height);
      var a = (w / h) / (img.naturalWidth / img.naturalHeight), op = getComputedStyle(img).objectPosition.split(' ').map(parseFloat);
      gl.uniform2f(U.fit, a > 1 ? 1 : a, a > 1 ? 1 / a : 1); gl.uniform2f(U.pos, op[0] / 100, op[1] / 100); gl.uniform2f(U.px, cv.width, cv.height);
    }
    function progress() {
      var s = box.dataset.track ? box.closest(box.dataset.track) : box, r = s.getBoundingClientRect(), H = innerHeight;
      if (box.dataset.move === 'exit') return Math.max(0, Math.min(1, -r.top / r.height));
      if (box.dataset.move === 'pin') return Math.max(0, Math.min(1, -r.top / Math.max(1, r.height - H)));
      return Math.max(0, Math.min(1, (H - r.top) / (H + r.height)));
    }
    function frame(now) {
      if (!run) return;
      var t = (now - t0) / 1000, amp = +(box.dataset.amp || .016), dt = now - last; last = now;
      /* a slow machine keeps the still photo */
      if (!dbg && count < 30 && count++ > 5) { cost += dt; if (count === 30 && cost / 24 > 40) { dead = true; run = false; cv.remove(); box.classList.remove('live'); return; } }
      idle += ((g[2] ? 0 : 1) - idle) * .02;
      m[0] += (g[0] + idle * Math.sin(t * .28) * .75 - m[0]) * .045; m[1] += (g[1] + idle * Math.cos(t * .21) * .5 - m[1]) * .045;
      dz += (progress() * +(box.dataset.dolly || .12) - dz) * .12;
      gl.uniform2f(U.m, m[0] * amp, m[1] * amp * .7); gl.uniform1f(U.t, t); gl.uniform1f(U.dolly, dz); gl.uniform1f(U.air, air);
      gl.drawArrays(gl.TRIANGLES, 0, 3);
      if (!box.classList.contains('live')) box.classList.add('live');
      requestAnimationFrame(frame);
    }
    function wake() { var go = seen && !held && !dead && !document.hidden; if (go && !run) { run = true; last = performance.now(); requestAnimationFrame(frame); } else if (!go) run = false; }
    /* everything slow happens off the main thread: decoding both pictures, compiling the shader */
    var par = gl.getExtension('KHR_parallel_shader_compile'); gl.linkProgram(P);
    function compiled() { return new Promise(function (ok) { (function look() { if (!par || gl.getProgramParameter(P, par.COMPLETION_STATUS_KHR)) ok(); else setTimeout(look, 60); })(); }); }
    function bitmap(i) { return i.decode().catch(function () {}).then(function () { return window.createImageBitmap ? createImageBitmap(i, { premultiplyAlpha: 'none', colorSpaceConversion: 'none' }).catch(function () { return i; }) : i; }); }
    depth.onload = function () {
      Promise.all([bitmap(img), bitmap(depth), compiled()]).then(function (got) {
        if (!gl.getProgramParameter(P, gl.LINK_STATUS)) { console.warn(gl.getProgramInfoLog(P)); return; }
        gl.useProgram(P); ['fit', 'pos', 'm', 'px', 't', 'dolly', 'air', 'I', 'D'].forEach(function (k) { U[k] = gl.getUniformLocation(P, k); });
        gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer()); gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
        var a = gl.getAttribLocation(P, 'p'); gl.enableVertexAttribArray(a); gl.vertexAttribPointer(a, 2, gl.FLOAT, false, 0, 0);
        tex(0, got[0]); tex(1, got[1]); gl.uniform1i(U.I, 0); gl.uniform1i(U.D, 1);
        img.after(cv); size(); gl.uniform2f(U.m, 0, 0); gl.drawArrays(gl.TRIANGLES, 0, 3); new ResizeObserver(size).observe(box);
        new IntersectionObserver(function (e) { seen = e[e.length - 1].isIntersecting; wake(); }).observe(box);
        document.addEventListener('visibilitychange', wake);
        cv.addEventListener('webglcontextlost', function () { dead = true; run = false; cv.remove(); box.classList.remove('live'); });
      });
    };
    addEventListener('pointermove', function (e) { if (e.pointerType === 'mouse') g = [e.clientX / innerWidth * 2 - 1, e.clientY / innerHeight * 2 - 1, 1]; }, { passive: true });
    document.documentElement.addEventListener('pointerleave', function () { g = [0, 0, 0]; });
    depth.src = box.dataset.depth;
    return { play: function () { held = false; wake(); }, pause: function () { held = true; wake(); } };
  }

  function start(box) {
    var img = box.querySelector('img'); img.loading = 'eager';
    if (img.complete && img.naturalWidth) return Scene(box);
    img.addEventListener('load', function () { Scene(box); }, { once: true });
  }
  addEventListener('load', function () {
    [].forEach.call(document.querySelectorAll('[data-depth]'), function (box) {
      if (box.closest('.hero')) { setTimeout(function () { if (!box.dataset.video) window.gfScene = Scene(box); }, 200); return; }
      if (small) return;
      /* prepared while the visitor is still at the top, so scrolling never waits for it */
      setTimeout(function () { (window.requestIdleCallback || setTimeout)(function () { start(box); }); }, 1800);
    });
  });
})();
