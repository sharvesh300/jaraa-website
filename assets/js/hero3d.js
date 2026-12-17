(() => {
  const canvas = document.getElementById('hero3d');
  if (!canvas || !window.THREE) return;
  try { if (!document.createElement('canvas').getContext('webgl')) return; } catch (e) { return; }
  const T = THREE;

  function gearShape(teeth, R, r, hole, spokes) {
    const s = new T.Shape(), step = Math.PI * 2 / teeth, P = (a, rad) => [Math.cos(a) * rad, Math.sin(a) * rad];
    for (let i = 0; i < teeth; i++) {
      const a = i * step;
      [[0, r], [.18, R], [.44, R], [.62, r]].forEach(([k, rad], j) => {
        const [x, y] = P(a + step * k, rad);
        (i === 0 && j === 0) ? s.moveTo(x, y) : s.lineTo(x, y);
      });
    }
    s.closePath();
    const h = new T.Path(); h.absarc(0, 0, hole, 0, Math.PI * 2, true); s.holes.push(h);
    for (let i = 0; i < spokes; i++) {
      const a = i / spokes * Math.PI * 2, c = new T.Path(), pr = (r + hole) / 2;
      c.absarc(Math.cos(a) * pr, Math.sin(a) * pr, (r - hole) * .26, 0, Math.PI * 2, true); s.holes.push(c);
    }
    return s;
  }
  function gear(teeth, R, r, hole, spokes, depth, color) {
    const g = new T.ExtrudeGeometry(gearShape(teeth, R, r, hole, spokes), { depth, bevelEnabled: true, bevelSize: .05, bevelThickness: .05, bevelSegments: 2, curveSegments: 20 });
    g.translate(0, 0, -depth / 2);
    const m = new T.Mesh(g, new T.MeshStandardMaterial({ color, metalness: .75, roughness: .32 }));
    m.add(new T.LineSegments(new T.EdgesGeometry(g, 40), new T.LineBasicMaterial({ color: 0xffffff, transparent: true, opacity: .16 })));
    return m;
  }

  const renderer = new T.WebGLRenderer({ canvas, antialias: true, alpha: true });
  renderer.setPixelRatio(Math.min(devicePixelRatio, 1.75));
  const scene = new T.Scene(), cam = new T.PerspectiveCamera(40, 1, .1, 100);
  cam.position.set(0, 0, 13);
  scene.add(new T.HemisphereLight(0xbfe3ff, 0x10283c, .9));
  const key = new T.DirectionalLight(0xffffff, 1.2); key.position.set(5, 6, 8); scene.add(key);
  const warm = new T.PointLight(0xea7926, 2.2, 40); warm.position.set(-6, -3, 5); scene.add(warm);

  const group = new T.Group(); scene.add(group);
  const big = gear(24, 3, 2.55, 1, 6, .9, 0x1981c3), small = gear(12, 1.55, 1.25, .45, 0, .9, 0xea7926);
  small.position.set(-4.35, -1.6, 0); small.rotation.z = Math.PI / 12;
  const ring = new T.Mesh(new T.TorusGeometry(4.3, .03, 12, 160), new T.MeshBasicMaterial({ color: 0xea7926, transparent: true, opacity: .6 }));
  group.add(big, small, ring);
  group.position.x = .6;

  const resize = () => {
    const w = canvas.clientWidth, h = canvas.clientHeight;
    renderer.setSize(w, h, false); cam.aspect = w / h; cam.updateProjectionMatrix();
  };
  resize(); addEventListener('resize', resize);

  let visible = true, mx = 0;
  new IntersectionObserver(e => { visible = e[0].isIntersecting; }).observe(canvas);
  document.addEventListener('visibilitychange', () => { visible = !document.hidden; });
  addEventListener('mousemove', e => { mx = (e.clientX / innerWidth - .5) * 2; }, { passive: true });

  const clock = new T.Clock();
  (function loop() {
    requestAnimationFrame(loop);
    if (!visible) return;
    const t = clock.getElapsedTime();
    big.rotation.z = t * .18; small.rotation.z = Math.PI / 12 - t * .36;
    ring.rotation.x = t * .2; ring.rotation.y = t * .15;
    group.rotation.y += ((mx * .25) - group.rotation.y) * .05;
    renderer.render(scene, cam);
  })();
  canvas.classList.add('ready');
})();
