import * as THREE from "three";
import { OrbitControls } from "three/examples/jsm/controls/OrbitControls.js";
import { EffectComposer } from "three/examples/jsm/postprocessing/EffectComposer.js";
import { RenderPass } from "three/examples/jsm/postprocessing/RenderPass.js";
import { UnrealBloomPass } from "three/examples/jsm/postprocessing/UnrealBloomPass.js";
import { SMAAPass } from "three/examples/jsm/postprocessing/SMAAPass.js";

export default function initCVScene({
    containerId = "cv-3d",
    canvasId = "cv-canvas",
    profileImageUrl = null,
} = {}) {
    const container = document.getElementById(containerId);
    const canvas = document.getElementById(canvasId);
    if (!container || !canvas) return () => {};

    // WebGL feature detect
    const gl =
        canvas.getContext("webgl2") ||
        canvas.getContext("webgl") ||
        canvas.getContext("experimental-webgl");
    if (!gl) return () => {};

    const renderer = new THREE.WebGLRenderer({
        canvas,
        alpha: true,
        antialias: true,
    });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.outputEncoding = THREE.sRGBEncoding;

    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0x071025);

    const camera = new THREE.PerspectiveCamera(
        45,
        container.clientWidth / container.clientHeight,
        0.1,
        2000,
    );
    camera.position.set(0, 0, 220);

    // Controls (subtle)
    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.enablePan = false;
    controls.minDistance = 120;
    controls.maxDistance = 400;
    controls.enableZoom = true;
    controls.rotateSpeed = 0.35;

    // Lights
    const hemi = new THREE.HemisphereLight(0xffffff, 0x444444, 0.35);
    scene.add(hemi);
    const dir = new THREE.DirectionalLight(0xffffff, 0.9);
    dir.position.set(50, 80, 100);
    scene.add(dir);

    // Profile texture
    const loader = new THREE.TextureLoader();
    const profileTex = profileImageUrl ? loader.load(profileImageUrl) : null;

    // Main object
    const geom = new THREE.BoxGeometry(120, 150, 14, 24, 24, 8);
    const mat = new THREE.MeshStandardMaterial({
        map: profileTex,
        metalness: 0.1,
        roughness: 0.45,
    });
    const main = new THREE.Mesh(geom, mat);
    main.position.set(0, 0, 0);
    main.rotation.y = 0.15;
    scene.add(main);

    // Decorative animated object
    const knotGeom = new THREE.TorusKnotGeometry(28, 6, 120, 16);
    const knotMat = new THREE.MeshStandardMaterial({
        color: 0xff88cc,
        emissive: 0x220022,
        roughness: 0.4,
        metalness: 0.6,
    });
    const knot = new THREE.Mesh(knotGeom, knotMat);
    knot.position.set(-90, 20, -60);
    knot.scale.set(0.6, 0.6, 0.6);
    scene.add(knot);

    // Floating orbs
    const orbGeo = new THREE.SphereGeometry(4, 12, 12);
    const orbs = [];
    for (let i = 0; i < 8; i++) {
        const orbMat = new THREE.MeshStandardMaterial({
            color: new THREE.Color().setHSL(Math.random(), 0.7, 0.5),
            roughness: 0.3,
            metalness: 0.2,
        });
        const orb = new THREE.Mesh(orbGeo, orbMat);
        orb.position.set(
            (Math.random() - 0.5) * 300,
            (Math.random() - 0.5) * 200,
            (Math.random() - 0.5) * 300,
        );
        scene.add(orb);
        orbs.push(orb);
    }

    // Particles
    const pCount = 300;
    const positions = new Float32Array(pCount * 3);
    for (let i = 0; i < pCount; i++) {
        positions[i * 3] = (Math.random() - 0.5) * 800;
        positions[i * 3 + 1] = (Math.random() - 0.5) * 500;
        positions[i * 3 + 2] = (Math.random() - 0.5) * 800;
    }
    const pGeo = new THREE.BufferGeometry();
    pGeo.setAttribute("position", new THREE.BufferAttribute(positions, 3));
    const pMat = new THREE.PointsMaterial({
        color: 0xffffff,
        size: 1.4,
        transparent: true,
        opacity: 0.12,
    });
    const points = new THREE.Points(pGeo, pMat);
    scene.add(points);

    // Composer + Bloom
    const composer = new EffectComposer(renderer);
    composer.addPass(new RenderPass(scene, camera));
    const bloom = new UnrealBloomPass(
        new THREE.Vector2(container.clientWidth, container.clientHeight),
        0.9,
        0.4,
        0.85,
    );
    bloom.threshold = 0.12;
    bloom.strength = 0.6;
    bloom.radius = 0.7;
    composer.addPass(bloom);
    if (renderer.getPixelRatio() === 1) {
        const smaa = new SMAAPass(
            container.clientWidth,
            container.clientHeight,
        );
        composer.addPass(smaa);
    }

    // Resize throttling using rAF
    let resizePending = false;
    function doResize() {
        const w = container.clientWidth,
            h = container.clientHeight;
        renderer.setSize(w, h);
        composer.setSize(w, h);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
        resizePending = false;
    }
    function scheduleResize() {
        if (!resizePending) {
            resizePending = true;
            requestAnimationFrame(doResize);
        }
    }
    window.addEventListener("resize", scheduleResize);

    // Visibility handling to pause when tab not visible
    let running = true;
    document.addEventListener("visibilitychange", () => {
        running = document.visibilityState === "visible";
    });

    // Interaction
    let mouseX = 0,
        mouseY = 0;
    container.addEventListener("mousemove", (e) => {
        const r = container.getBoundingClientRect();
        mouseX = (e.clientX - r.left) / r.width - 0.5;
        mouseY = (e.clientY - r.top) / r.height - 0.5;
    });

    // Animation loop
    const clock = new THREE.Clock();
    function animate() {
        if (running) {
            const t = clock.getElapsedTime();
            main.rotation.x += (-mouseY * 0.6 - main.rotation.x) * 0.06;
            main.rotation.y += (mouseX * 1.2 - main.rotation.y) * 0.06;
            main.position.y = Math.sin(t * 0.8) * 4;
            knot.rotation.x += 0.006;
            knot.rotation.y += 0.012;
            points.rotation.y = t * 0.02;
            orbs.forEach((o, idx) => {
                o.position.y += Math.sin(t * 0.5 + idx) * 0.002;
            });
            controls.update();
            composer.render();
        }
        requestAnimationFrame(animate);
    }
    animate();

    // Return cleanup function
    return () => {
        window.removeEventListener("resize", scheduleResize);
        // dispose three resources
        scene.traverse((obj) => {
            if (obj.material) {
                if (Array.isArray(obj.material))
                    obj.material.forEach((m) => m.dispose());
                else obj.material.dispose();
            }
            if (obj.geometry) obj.geometry.dispose();
        });
        renderer.dispose();
    };
}
