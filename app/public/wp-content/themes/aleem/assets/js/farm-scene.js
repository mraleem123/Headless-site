(function () {
	'use strict';

	if (typeof window.THREE === 'undefined') {
		return;
	}

	var canvas = document.getElementById('farm-pasture-canvas');
	if (!canvas) {
		return;
	}

	var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var THREE = window.THREE;
	var container = canvas.parentElement;

	var scene = new THREE.Scene();
	scene.background = new THREE.Color(0xdbe8df);
	scene.fog = new THREE.FogExp2(0xdbe8df, 0.038);

	var width = container.clientWidth || 640;
	var height = container.clientHeight || 380;
	var camera = new THREE.PerspectiveCamera(40, width / height, 0.1, 100);
	camera.position.set(0, 4.2, 10.5);
	camera.lookAt(0, 1.1, 0);

	var renderer;
	try {
		renderer = new THREE.WebGLRenderer({ canvas: canvas, antialias: true, alpha: false });
	} catch (e) {
		return;
	}
	renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
	renderer.setSize(width, height, false);
	renderer.shadowMap.enabled = true;
	renderer.shadowMap.type = THREE.PCFSoftShadowMap;

	// Warm morning sunlight and soft sky fill
	var hemiLight = new THREE.HemisphereLight(0xf6f3e8, 0x4b6a48, 0.85);
	scene.add(hemiLight);

	var sunLight = new THREE.DirectionalLight(0xfff1d6, 1.15);
	sunLight.position.set(7, 10, 6);
	sunLight.castShadow = true;
	sunLight.shadow.mapSize.width = 1024;
	sunLight.shadow.mapSize.height = 1024;
	sunLight.shadow.camera.near = 1;
	sunLight.shadow.camera.far = 30;
	sunLight.shadow.camera.left = -8;
	sunLight.shadow.camera.right = 8;
	sunLight.shadow.camera.top = 8;
	sunLight.shadow.camera.bottom = -8;
	scene.add(sunLight);

	// Soft rolling green pasture hill
	var hillGeo = new THREE.SphereGeometry(12, 48, 32, 0, Math.PI * 2, 0, Math.PI * 0.42);
	var hillMat = new THREE.MeshStandardMaterial({
		color: 0x6f9361,
		roughness: 0.92,
		metalness: 0.0
	});
	var hill = new THREE.Mesh(hillGeo, hillMat);
	hill.position.set(0, -9.8, 0);
	hill.receiveShadow = true;
	scene.add(hill);

	// Secondary distant ridge
	var ridgeGeo = new THREE.SphereGeometry(14, 36, 24, 0, Math.PI * 2, 0, Math.PI * 0.35);
	var ridgeMat = new THREE.MeshStandardMaterial({ color: 0x8aa882, roughness: 0.95 });
	var ridge = new THREE.Mesh(ridgeGeo, ridgeMat);
	ridge.position.set(-4, -10.8, -9);
	scene.add(ridge);

	// Graceful shade oak tree
	var treeGroup = new THREE.Group();
	treeGroup.position.set(-2.5, 1.85, -1.8);

	var trunkGeo = new THREE.CylinderGeometry(0.18, 0.32, 2.2, 10);
	var trunkMat = new THREE.MeshStandardMaterial({ color: 0x6b4f3b, roughness: 0.9 });
	var trunk = new THREE.Mesh(trunkGeo, trunkMat);
	trunk.position.y = 1.05;
	trunk.castShadow = true;
	treeGroup.add(trunk);

	var canopyGroup = new THREE.Group();
	canopyGroup.position.y = 2.35;
	var leafMat1 = new THREE.MeshStandardMaterial({ color: 0x3b6343, roughness: 0.85 });
	var leafMat2 = new THREE.MeshStandardMaterial({ color: 0x4f7a53, roughness: 0.85 });

	var puffSpecs = [
		[0, 0.3, 0, 1.35, leafMat1],
		[-0.95, -0.05, 0.35, 0.95, leafMat2],
		[0.95, 0.05, -0.25, 1.0, leafMat2],
		[0.2, 0.75, 0.4, 0.9, leafMat1]
	];
	puffSpecs.forEach(function (spec) {
		var puff = new THREE.Mesh(new THREE.IcosahedronGeometry(spec[3], 2), spec[4]);
		puff.position.set(spec[0], spec[1], spec[2]);
		puff.castShadow = true;
		canopyGroup.add(puff);
	});
	treeGroup.add(canopyGroup);
	scene.add(treeGroup);

	// Helper to build a tranquil stylized grazing sheep
	function createSheep(x, y, z, rotY, scale) {
		var sheep = new THREE.Group();
		sheep.position.set(x, y, z);
		sheep.rotation.y = rotY;
		sheep.scale.setScalar(scale || 1);

		var woolMat = new THREE.MeshStandardMaterial({ color: 0xf6f1e6, roughness: 0.95 });
		var darkMat = new THREE.MeshStandardMaterial({ color: 0x3b352f, roughness: 0.85 });

		var body = new THREE.Group();
		var puffCoords = [
			[0, 0.42, 0, 0.36],
			[0.18, 0.44, 0.08, 0.28],
			[-0.18, 0.41, -0.06, 0.29],
			[0.05, 0.46, -0.14, 0.27]
		];
		puffCoords.forEach(function (c) {
			var w = new THREE.Mesh(new THREE.IcosahedronGeometry(c[3], 1), woolMat);
			w.position.set(c[0], c[1], c[2]);
			w.castShadow = true;
			body.add(w);
		});
		sheep.add(body);

		var headGroup = new THREE.Group();
		headGroup.position.set(0.38, 0.46, 0);
		var head = new THREE.Mesh(new THREE.SphereGeometry(0.15, 12, 12), darkMat);
		head.scale.set(1.2, 0.95, 0.9);
		head.castShadow = true;
		headGroup.add(head);

		var earGeo = new THREE.SphereGeometry(0.05, 8, 8);
		var earL = new THREE.Mesh(earGeo, darkMat);
		earL.position.set(-0.04, 0.05, 0.14);
		earL.scale.set(0.7, 0.5, 1.3);
		var earR = earL.clone();
		earR.position.z = -0.14;
		headGroup.add(earL, earR);
		sheep.add(headGroup);

		var legGeo = new THREE.CylinderGeometry(0.04, 0.035, 0.32, 8);
		[
			[-0.16, 0.16, 0.13],
			[-0.16, 0.16, -0.13],
			[0.16, 0.16, 0.13],
			[0.16, 0.16, -0.13]
		].forEach(function (p) {
			var leg = new THREE.Mesh(legGeo, darkMat);
			leg.position.set(p[0], p[1], p[2]);
			leg.castShadow = true;
			sheep.add(leg);
		});

		return { root: sheep, head: headGroup, baseY: y };
	}

	var flock = [
		createSheep(0.8, 2.05, 1.2, -0.6, 1.05),
		createSheep(2.3, 1.85, -0.2, 2.4, 0.92),
		createSheep(-0.4, 2.02, 2.4, 0.9, 0.85)
	];
	flock.forEach(function (item) {
		scene.add(item.root);
	});

	// Subtle sunlit pollen motes drifting above the grass
	var particleCount = 45;
	var pGeo = new THREE.BufferGeometry();
	var pPos = new Float32Array(particleCount * 3);
	for (var i = 0; i < particleCount; i++) {
		pPos[i * 3] = (Math.random() - 0.5) * 10;
		pPos[i * 3 + 1] = 2.0 + Math.random() * 3.5;
		pPos[i * 3 + 2] = (Math.random() - 0.5) * 6;
	}
	pGeo.setAttribute('position', new THREE.BufferAttribute(pPos, 3));
	var pMat = new THREE.PointsMaterial({
		color: 0xfff3c4,
		size: 0.08,
		transparent: true,
		opacity: 0.7
	});
	var particles = new THREE.Points(pGeo, pMat);
	scene.add(particles);

	var targetMouseX = 0;
	var targetMouseY = 0;
	container.addEventListener('pointermove', function (ev) {
		var rect = container.getBoundingClientRect();
		targetMouseX = ((ev.clientX - rect.left) / rect.width - 0.5) * 2;
		targetMouseY = ((ev.clientY - rect.top) / rect.height - 0.5) * 2;
	});

	function handleResize() {
		var w = container.clientWidth || 640;
		var h = container.clientHeight || 380;
		camera.aspect = w / h;
		camera.updateProjectionMatrix();
		renderer.setSize(w, h, false);
	}
	window.addEventListener('resize', handleResize);

	var clock = new THREE.Clock();

	function animate() {
		if (!prefersReducedMotion) {
			window.requestAnimationFrame(animate);
		}
		var t = clock.getElapsedTime();

		canopyGroup.rotation.z = Math.sin(t * 0.7) * 0.022;
		canopyGroup.rotation.x = Math.cos(t * 0.5) * 0.015;

		flock.forEach(function (item, idx) {
			var phase = t * 1.15 + idx * 1.9;
			item.head.rotation.z = -0.35 + Math.sin(phase) * 0.16;
			item.root.position.y = item.baseY + Math.sin(phase * 0.6) * 0.015;
		});

		particles.rotation.y = t * 0.03;

		camera.position.x += (targetMouseX * 1.25 - camera.position.x) * 0.04;
		camera.position.y += (4.2 - targetMouseY * 0.45 - camera.position.y) * 0.04;
		camera.lookAt(0, 1.35, 0);

		renderer.render(scene, camera);
	}

	animate();
})();
