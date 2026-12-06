(() => {
  'use strict';

  const hero = document.querySelector('.shop-hero');
  if (!hero || !window.IntersectionObserver || !window.ResizeObserver) return;

  const image = hero.querySelector('picture img');
  const mobile = hero.querySelector('picture source');
  const canvas = hero.querySelector('.shop-hero-depth');
  const mobileImageUrl = new URL(mobile.srcset, document.baseURI).href;
  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const mouse = matchMedia('(hover: hover) and (pointer: fine)');
  const maps = new Map();
  const clamp = (value, min, max) => Math.min(max, Math.max(min, value));

  function compile(gl, type, source) {
    const shader = gl.createShader(type);
    gl.shaderSource(shader, source);
    gl.compileShader(shader);
    if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS)) throw new Error('Shader indisponible.');
    return shader;
  }

  function createRenderer() {
    const gl = canvas.getContext('webgl', {
      alpha: false,
      antialias: false,
      depth: false,
      powerPreference: 'low-power',
    });
    if (!gl) return null;

    const vertex = compile(gl, gl.VERTEX_SHADER, `
      attribute vec2 aPosition;
      varying vec2 vView;
      void main() {
        vView = vec2(aPosition.x + 1.0, 1.0 - aPosition.y) * 0.5;
        gl_Position = vec4(aPosition, 0.0, 1.0);
      }
    `);
    const fragment = compile(gl, gl.FRAGMENT_SHADER, `
      #ifdef GL_FRAGMENT_PRECISION_HIGH
      precision highp float;
      #else
      precision mediump float;
      #endif
      uniform sampler2D uPhoto;
      uniform sampler2D uDepth;
      uniform vec2 uVisible;
      uniform vec2 uCenter;
      uniform vec2 uShift;
      uniform float uZoom;
      varying vec2 vView;
      void main() {
        vec2 uv = uCenter + (vView - 0.5) * uVisible / uZoom;
        float close = smoothstep(0.005, 0.4, texture2D(uDepth, uv).r);
        vec2 displacement = uShift * uVisible * close;
        gl_FragColor = texture2D(uPhoto, uv + displacement);
      }
    `);
    const program = gl.createProgram();
    gl.attachShader(program, vertex);
    gl.attachShader(program, fragment);
    gl.linkProgram(program);
    if (!gl.getProgramParameter(program, gl.LINK_STATUS)) throw new Error('Programme WebGL indisponible.');
    gl.deleteShader(vertex);
    gl.deleteShader(fragment);
    gl.useProgram(program);

    const buffer = gl.createBuffer();
    gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 1, -1, -1, 1, 1, 1]), gl.STATIC_DRAW);
    const position = gl.getAttribLocation(program, 'aPosition');
    gl.enableVertexAttribArray(position);
    gl.vertexAttribPointer(position, 2, gl.FLOAT, false, 0, 0);

    const textures = ['uPhoto', 'uDepth'].map((name, unit) => {
      const texture = gl.createTexture();
      gl.activeTexture(gl.TEXTURE0 + unit);
      gl.bindTexture(gl.TEXTURE_2D, texture);
      gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
      gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
      gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
      gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
      gl.uniform1i(gl.getUniformLocation(program, name), unit);
      return texture;
    });
    const visible = gl.getUniformLocation(program, 'uVisible');
    const center = gl.getUniformLocation(program, 'uCenter');
    const shift = gl.getUniformLocation(program, 'uShift');
    const zoom = gl.getUniformLocation(program, 'uZoom');

    return {
      upload(depth) {
        [image, depth].forEach((asset, unit) => {
          gl.activeTexture(gl.TEXTURE0 + unit);
          gl.bindTexture(gl.TEXTURE_2D, textures[unit]);
          gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, asset);
        });
        if (gl.getError() !== gl.NO_ERROR) throw new Error('Textures WebGL indisponibles.');
      },
      draw(width, height, progress, x, y) {
        const ratio = Math.min(window.devicePixelRatio || 1, 2);
        const pixelsWide = Math.max(1, Math.floor(width * ratio));
        const pixelsHigh = Math.max(1, Math.floor(height * ratio));
        if (canvas.width !== pixelsWide || canvas.height !== pixelsHigh) {
          canvas.width = pixelsWide;
          canvas.height = pixelsHigh;
        }
        gl.viewport(0, 0, gl.drawingBufferWidth, gl.drawingBufferHeight);

        const cover = Math.max(width / image.naturalWidth, height / image.naturalHeight);
        const uvWidth = width / (image.naturalWidth * cover);
        const uvHeight = height / (image.naturalHeight * cover);
        // Match the static picture's 50% 35% object-position on both textures.
        gl.uniform2f(visible, uvWidth, uvHeight);
        gl.uniform2f(center, (1 - uvWidth) * 0.50 + uvWidth / 2, (1 - uvHeight) * 0.35 + uvHeight / 2);

        const moveX = progress * -0.007 + x * 0.004;
        const moveY = progress * 0.014 + y * 0.004;
        const magnitude = Math.hypot(moveX, moveY);
        const limit = magnitude > 0.018 ? 0.018 / magnitude : 1;
        // Ease from the exact static crop. Zoom provides the overscan as the offset grows.
        const pointerZoom = Math.max(Math.abs(x), Math.abs(y)) * 0.014 * (1 - progress);
        const magnification = 1 + progress * 0.08 + pointerZoom;
        const offsetX = moveX * limit;
        const offsetY = moveY * limit * width / height;
        const maxOffset = Math.max(Math.abs(offsetX), Math.abs(offsetY));
        const overscan = (1 - 1 / magnification) * 0.5;
        const contained = maxOffset > overscan ? overscan / maxOffset : 1;
        gl.uniform2f(shift, offsetX * contained, offsetY * contained);
        gl.uniform1f(zoom, magnification);
        gl.drawArrays(gl.TRIANGLE_STRIP, 0, 4);
      },
    };
  }

  function depthImage(url) {
    if (!maps.has(url)) {
      maps.set(url, new Promise((resolve, reject) => {
        const depth = new Image();
        depth.onload = () => resolve(depth);
        depth.onerror = reject;
        depth.src = url;
      }));
    }
    return maps.get(url);
  }

  let renderer;
  let unsupported = false;
  let contextLost = false;
  let visible = false;
  let activeImage = '';
  let pendingImage = '';
  let revision = 0;
  let frame = 0;
  let progress = 0;
  let pointerX = 0;
  let pointerY = 0;
  let targetX = 0;
  let targetY = 0;

  const canRun = () => visible && !document.hidden && !reduced.matches && !contextLost && !unsupported;

  function stop() {
    cancelAnimationFrame(frame);
    frame = 0;
  }

  function schedule() {
    if (!frame && canRun() && activeImage && activeImage === image.currentSrc) {
      frame = requestAnimationFrame(tick);
    }
  }

  function approach(current, target) {
    return Math.abs(target - current) < 0.0005 ? target : current + (target - current) * 0.17;
  }

  function tick() {
    frame = 0;
    if (!canRun() || activeImage !== image.currentSrc) return;
    const width = hero.clientWidth;
    const height = hero.clientHeight;
    if (!width || !height) return;

    const targetProgress = clamp(window.scrollY / height, 0, 1);
    progress = approach(progress, targetProgress);
    pointerX = approach(pointerX, targetX);
    pointerY = approach(pointerY, targetY);
    renderer.draw(width, height, progress, pointerX, pointerY);
    canvas.classList.add('is-ready');
    if (progress !== targetProgress || pointerX !== targetX || pointerY !== targetY) schedule();
  }

  async function prepare() {
    const url = image.currentSrc;
    if (!url || !canRun() || url === pendingImage) return;
    if (url === activeImage) {
      schedule();
      return;
    }
    canvas.classList.remove('is-ready');
    activeImage = '';
    pendingImage = url;
    const request = ++revision;
    try {
      renderer ??= createRenderer();
      if (!renderer) {
        unsupported = true;
        return;
      }
      const map = (url === mobileImageUrl ? mobile : image).dataset.depthMap;
      const [depth] = await Promise.all([depthImage(map), image.decode()]);
      if (request !== revision || !canRun() || image.currentSrc !== url) return;
      renderer.upload(depth);
      activeImage = url;
      schedule();
    } catch {
      if (request === revision) canvas.classList.remove('is-ready');
    } finally {
      if (request === revision) pendingImage = '';
    }
  }

  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    if (visible) prepare();
    else stop();
  }).observe(hero);
  new ResizeObserver(() => prepare()).observe(hero);
  window.addEventListener('scroll', schedule, { passive: true });
  image.addEventListener('load', prepare);
  document.addEventListener('visibilitychange', () => document.hidden ? stop() : prepare());
  reduced.addEventListener('change', () => {
    if (reduced.matches) {
      stop();
      canvas.classList.remove('is-ready');
    } else {
      prepare();
    }
  });

  hero.addEventListener('pointermove', (event) => {
    if (!mouse.matches || event.pointerType !== 'mouse') return;
    const box = hero.getBoundingClientRect();
    targetX = clamp((event.clientX - box.left) / box.width * 2 - 1, -1, 1);
    targetY = clamp((event.clientY - box.top) / box.height * 2 - 1, -1, 1);
    schedule();
  }, { passive: true });
  function resetPointer() {
    targetX = 0;
    targetY = 0;
    schedule();
  }
  hero.addEventListener('pointerleave', resetPointer);
  mouse.addEventListener('change', resetPointer);

  canvas.addEventListener('webglcontextlost', (event) => {
    event.preventDefault();
    contextLost = true;
    revision++;
    renderer = null;
    activeImage = '';
    pendingImage = '';
    stop();
    canvas.classList.remove('is-ready');
  });
  canvas.addEventListener('webglcontextrestored', () => {
    contextLost = false;
    prepare();
  });
})();
