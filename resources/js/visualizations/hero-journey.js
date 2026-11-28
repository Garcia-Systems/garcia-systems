import * as THREE from 'three';

// The steps, their 3D positions, and the "you are here" state all come from the
// Blade component (resources/views/components/journey-visual.blade.php).
const GROUP_COLORS = { backend: 0x4594ff, ml: 0x5ee7f7, ai: 0x9a82ff };
const NODE_STYLES = {
    done: { emissive: 0.85, halo: 0.5, scale: 1 },
    current: { emissive: 1.6, halo: 0.9, scale: 1.45 },
    active: { emissive: 0.6, halo: 0.4, scale: 1 },
    next: { emissive: 0.2, halo: 0.16, scale: 0.9 },
};
const LABEL_SAFE_INSET = 10;
const BASE_ROTATION = { x: 0.08, y: -0.16 };

const supportsWebGL = () => {
    try {
        const canvas = document.createElement('canvas');
        return Boolean(window.WebGLRenderingContext && (canvas.getContext('webgl2') || canvas.getContext('webgl')));
    } catch {
        return false;
    }
};

const numbers = (value) => (value ?? '').split(',').map(Number);

/**
 * @param {HTMLElement} root  The [data-hero-journey] element.
 * @param {{ animate?: boolean }} options  animate: false renders a single static frame.
 */
export function createHeroJourney(root, { animate = true } = {}) {
    const canvasHost = root.querySelector('[data-hero-journey-canvas]');
    const steps = [...root.querySelectorAll('[data-journey-node]')].map((label) => ({
        label,
        state: label.dataset.state in NODE_STYLES ? label.dataset.state : 'next',
        color: GROUP_COLORS[label.dataset.group] ?? GROUP_COLORS.ml,
        position: new THREE.Vector3(...numbers(label.dataset.position)),
        direction: numbers(label.dataset.direction),
    }));

    if (!canvasHost || steps.length < 2 || !supportsWebGL()) {
        root.classList.add('is-fallback');
        return null;
    }

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(38, 1, 0.1, 50);
    camera.position.set(0, 0, 12.8);

    const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true, powerPreference: 'high-performance' });
    renderer.setClearColor(0x000000, 0);
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    canvasHost.append(renderer.domElement);

    const journey = new THREE.Group();
    journey.rotation.set(BASE_ROTATION.x, BASE_ROTATION.y, 0);
    scene.add(journey);
    scene.add(new THREE.AmbientLight(0x8cbcff, 0.65));
    const keyLight = new THREE.PointLight(0x5ee7f7, 24, 20);
    keyLight.position.set(1.5, 2, 5);
    scene.add(keyLight);
    const violetLight = new THREE.PointLight(0x9a82ff, 16, 18);
    violetLight.position.set(-4, -2, 3);
    scene.add(violetLight);

    const curve = new THREE.CatmullRomCurve3(steps.map((step) => step.position), false, 'catmullrom', 0.5);
    const currentIndex = steps.findIndex((step) => step.state === 'current');
    // Without a marker the whole path is shown as travelled.
    const reached = currentIndex < 0 ? 1 : currentIndex / (steps.length - 1);

    createPath(curve, reached, journey);
    const nodeGeometry = new THREE.IcosahedronGeometry(0.2, 1);
    const nodes = steps.map((step) => createNode(step, nodeGeometry, journey));
    const marker = currentIndex < 0 ? null : createMarker(steps[currentIndex].position, journey);
    const traveller = reached > 0 && animate ? createTraveller(journey) : null;
    const particles = createParticles(root.clientWidth < 640 ? 48 : 96);
    journey.add(particles);

    const targetRotation = new THREE.Vector2(BASE_ROTATION.y, BASE_ROTATION.x);
    const projected = new THREE.Vector3();
    const cameraSpace = new THREE.Vector3();
    const clock = new THREE.Clock();
    let frame = 0;
    let visible = true;
    let destroyed = false;

    const resize = () => {
        const width = Math.max(root.clientWidth, 1);
        const height = Math.max(root.clientHeight, 1);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, width < 640 ? 1.25 : 1.75));
        renderer.setSize(width, height, false);
        camera.aspect = width / height;
        camera.position.z = width < 420 ? 14.4 : width < 520 ? 13.6 : 12.8;
        camera.updateProjectionMatrix();
        steps.forEach((step) => { step.size = { width: step.label.offsetWidth, height: step.label.offsetHeight }; });
    };

    const positionLabels = () => {
        const width = root.clientWidth;
        const height = root.clientHeight;
        const gapScale = width < 520 ? 0.7 : 1;
        nodes.forEach(({ step, group }) => {
            group.getWorldPosition(projected);
            cameraSpace.copy(projected).applyMatrix4(camera.matrixWorldInverse);
            projected.project(camera);
            const { width: labelWidth, height: labelHeight } = step.size ?? { width: 0, height: 0 };
            const gap = (step.state === 'current' ? 38 : 16) * gapScale;
            const [dx, dy] = step.direction;
            const x = THREE.MathUtils.clamp(
                (projected.x * 0.5 + 0.5) * width + dx * (gap + labelWidth / 2),
                labelWidth / 2 + LABEL_SAFE_INSET,
                width - labelWidth / 2 - LABEL_SAFE_INSET,
            );
            const y = THREE.MathUtils.clamp(
                (-projected.y * 0.5 + 0.5) * height + dy * (gap + labelHeight / 2),
                labelHeight / 2 + LABEL_SAFE_INSET,
                height - labelHeight / 2 - LABEL_SAFE_INSET,
            );
            const onScreen = cameraSpace.z < 0 && projected.z > -1 && projected.z < 1;
            step.label.style.transform = `translate3d(${x.toFixed(1)}px, ${y.toFixed(1)}px, 0) translate(-50%, -50%)`;
            step.label.style.visibility = onScreen ? 'visible' : 'hidden';
        });
    };

    const draw = (elapsed) => {
        journey.updateMatrixWorld();
        if (marker) {
            // The sonar ring expands and fades; in a static frame it rests part-way out.
            const pulse = animate ? (elapsed * 0.42) % 1 : 0.45;
            marker.pulse.scale.setScalar(1 + pulse * 1.1);
            marker.pulse.material.opacity = 0.7 * (1 - pulse);
            marker.beacon.position.y = 1.02 + (animate ? Math.sin(elapsed * 1.6) * 0.09 : 0);
            marker.beacon.rotation.y = elapsed * 0.9;
            // Keep the rings facing the viewer while the path sways.
            marker.rings.quaternion.copy(journey.quaternion).invert();
        }
        renderer.render(scene, camera);
        positionLabels();
    };

    const render = () => {
        if (destroyed || !visible || document.hidden) return;
        const elapsed = clock.getElapsedTime();
        const swayY = Math.sin(elapsed * 0.22) * 0.07;
        journey.rotation.y += (targetRotation.x + swayY - journey.rotation.y) * 0.025;
        journey.rotation.x += (targetRotation.y - journey.rotation.x) * 0.025;
        nodes.forEach(({ step, group, halo }, index) => {
            group.position.y = step.position.y + Math.sin(elapsed * 0.42 + index * 0.7) * 0.045;
            group.rotation.y = elapsed * 0.16 + index;
            if (step.state === 'active') halo.material.opacity = 0.4 + Math.sin(elapsed * 1.4 + index) * 0.18;
        });
        if (marker) marker.group.position.y = nodes[currentIndex].group.position.y;
        if (traveller) traveller.position.copy(curve.getPoint(((elapsed * 0.12) % 1) * reached));
        particles.rotation.y = elapsed * 0.012;
        draw(elapsed);
        frame = requestAnimationFrame(render);
    };

    const resume = () => {
        cancelAnimationFrame(frame);
        if (animate && visible && !document.hidden) frame = requestAnimationFrame(render);
    };
    const onPointerMove = (event) => {
        const bounds = root.getBoundingClientRect();
        const x = (event.clientX - bounds.left) / bounds.width - 0.5;
        const y = (event.clientY - bounds.top) / bounds.height - 0.5;
        targetRotation.set(BASE_ROTATION.y + x * 0.2, BASE_ROTATION.x + y * 0.12);
    };
    const onPointerLeave = () => targetRotation.set(BASE_ROTATION.y, BASE_ROTATION.x);
    const resizeObserver = new ResizeObserver(() => {
        resize();
        if (!animate) draw(0);
    });
    const visibilityObserver = new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        resume();
    }, { threshold: 0.01 });

    resizeObserver.observe(root);
    if (animate) {
        visibilityObserver.observe(root);
        root.addEventListener('pointermove', onPointerMove, { passive: true });
        root.addEventListener('pointerleave', onPointerLeave);
        document.addEventListener('visibilitychange', resume);
    }
    resize();
    draw(0);
    root.classList.add('is-three-ready');
    resume();

    return () => {
        destroyed = true;
        cancelAnimationFrame(frame);
        resizeObserver.disconnect();
        visibilityObserver.disconnect();
        document.removeEventListener('visibilitychange', resume);
        root.removeEventListener('pointermove', onPointerMove);
        root.removeEventListener('pointerleave', onPointerLeave);
        scene.traverse((object) => {
            object.geometry?.dispose();
            if (Array.isArray(object.material)) object.material.forEach((material) => material.dispose());
            else object.material?.dispose();
        });
        renderer.dispose();
        renderer.domElement.remove();
        steps.forEach((step) => step.label.removeAttribute('style'));
        root.classList.remove('is-three-ready');
    };
}

// The travelled part of the path is a glowing tube; the part ahead is a dim dashed line.
function createPath(curve, reached, parent) {
    const sample = (from, to, count) => Array.from({ length: count + 1 }, (_, index) => curve.getPoint(from + ((to - from) * index) / count));

    if (reached > 0) {
        const travelled = new THREE.CatmullRomCurve3(sample(0, reached, 48));
        parent.add(
            new THREE.Mesh(new THREE.TubeGeometry(travelled, 120, 0.035, 6), new THREE.MeshBasicMaterial({ color: 0x8cf3ff, transparent: true, opacity: 0.92 })),
            new THREE.Mesh(new THREE.TubeGeometry(travelled, 120, 0.1, 8), new THREE.MeshBasicMaterial({ color: 0x5ee7f7, transparent: true, opacity: 0.13, depthWrite: false })),
        );
    }

    if (reached < 1) {
        const ahead = new THREE.Line(
            new THREE.BufferGeometry().setFromPoints(sample(reached, 1, 80)),
            new THREE.LineDashedMaterial({ color: 0x9a82ff, dashSize: 0.16, gapSize: 0.13, transparent: true, opacity: 0.6 }),
        );
        ahead.computeLineDistances();
        parent.add(ahead);
    }
}

function createNode(step, geometry, parent) {
    const style = NODE_STYLES[step.state];
    const group = new THREE.Group();
    group.position.copy(step.position);
    group.scale.setScalar(style.scale);
    const orb = new THREE.Mesh(geometry, new THREE.MeshStandardMaterial({ color: 0x102943, emissive: step.color, emissiveIntensity: style.emissive, metalness: 0.5, roughness: 0.28 }));
    const halo = new THREE.Mesh(new THREE.RingGeometry(0.3, 0.36, 24), new THREE.MeshBasicMaterial({ color: step.color, transparent: true, opacity: style.halo, side: THREE.DoubleSide }));
    halo.rotation.x = Math.PI / 2;
    group.add(orb, halo);
    parent.add(group);
    return { step, group, halo };
}

// "You are here": a steady ring, an expanding sonar ring, and a beacon above the node.
function createMarker(position, parent) {
    const group = new THREE.Group();
    group.position.copy(position);
    const rings = new THREE.Group();
    const steady = new THREE.Mesh(new THREE.RingGeometry(0.5, 0.54, 48), new THREE.MeshBasicMaterial({ color: 0xeaffff, transparent: true, opacity: 0.9, side: THREE.DoubleSide }));
    const pulse = new THREE.Mesh(new THREE.RingGeometry(0.5, 0.56, 48), new THREE.MeshBasicMaterial({ color: 0x5ee7f7, transparent: true, opacity: 0.7, side: THREE.DoubleSide, depthWrite: false }));
    rings.add(steady, pulse);
    const beacon = new THREE.Mesh(new THREE.OctahedronGeometry(0.17, 0), new THREE.MeshStandardMaterial({ color: 0xeaffff, emissive: 0x5ee7f7, emissiveIntensity: 1.8, metalness: 0.3, roughness: 0.2, flatShading: true }));
    beacon.position.y = 1.02;
    const stem = new THREE.Line(
        new THREE.BufferGeometry().setFromPoints([new THREE.Vector3(0, 0.36, 0), new THREE.Vector3(0, 0.8, 0)]),
        new THREE.LineBasicMaterial({ color: 0x5ee7f7, transparent: true, opacity: 0.6 }),
    );
    group.add(rings, beacon, stem);
    parent.add(group);
    return { group, rings, pulse, beacon };
}

function createTraveller(parent) {
    const traveller = new THREE.Mesh(new THREE.SphereGeometry(0.075, 10, 10), new THREE.MeshBasicMaterial({ color: 0xffffff }));
    parent.add(traveller);
    return traveller;
}

function createParticles(count) {
    const positions = new Float32Array(count * 3);
    for (let index = 0; index < count; index += 1) {
        const seed = index + 1;
        positions[index * 3] = Math.sin(seed * 12.9898) * 5.6;
        positions[index * 3 + 1] = Math.cos(seed * 7.233) * 4.1;
        positions[index * 3 + 2] = Math.sin(seed * 3.117) * 3.2 - 1;
    }
    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    return new THREE.Points(geometry, new THREE.PointsMaterial({ color: 0x75dfff, size: 0.025, transparent: true, opacity: 0.46, depthWrite: false }));
}
