/**
 * Atelier 3D — Interactive Three.js WebGL Interior & Furniture Engine
 */
(function () {
  "use strict";

  const mount = document.getElementById("threeCanvasMount");
  if (!mount || typeof THREE === "undefined") return;

  const isEn = window.APP_LANG === "en";

  // 1. Scene, Camera, Renderer
  const scene = new THREE.Scene();
  scene.background = new THREE.Color("#e8e4dc");

  const width = mount.clientWidth || 800;
  const height = mount.clientHeight || 620;

  const camera = new THREE.PerspectiveCamera(45, width / height, 0.1, 100);
  camera.position.set(4.8, 3.8, 5.2);

  const renderer = new THREE.WebGLRenderer({ antialias: true });
  renderer.setSize(width, height);
  renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
  renderer.shadowMap.enabled = true;
  renderer.shadowMap.type = THREE.PCFSoftShadowMap;
  mount.appendChild(renderer.domElement);

  const controls = new THREE.OrbitControls(camera, renderer.domElement);
  controls.enableDamping = true;
  controls.dampingFactor = 0.06;
  controls.maxPolarAngle = Math.PI / 2 - 0.04;
  controls.minDistance = 2.5;
  controls.maxDistance = 11;

  // 2. Architectural Room Shell (Floor + 2 Cutaway Walls)
  const floorMat = new THREE.MeshStandardMaterial({
    color: document.getElementById("roomFloorColor").value || "#8c6d4f",
    roughness: 0.65,
    metalness: 0.08
  });
  const floorMesh = new THREE.Mesh(new THREE.BoxGeometry(6.4, 0.16, 5.6), floorMat);
  floorMesh.position.y = -0.08;
  floorMesh.receiveShadow = true;
  scene.add(floorMesh);

  const wallMat = new THREE.MeshStandardMaterial({
    color: document.getElementById("roomWallColor").value || "#f2efe9",
    roughness: 0.85
  });

  const backWall = new THREE.Mesh(new THREE.BoxGeometry(6.4, 2.8, 0.14), wallMat);
  backWall.position.set(0, 1.4, -2.73);
  backWall.receiveShadow = true;
  scene.add(backWall);

  const leftWall = new THREE.Mesh(new THREE.BoxGeometry(0.14, 2.8, 5.6), wallMat);
  leftWall.position.set(-3.13, 1.4, 0);
  leftWall.receiveShadow = true;
  scene.add(leftWall);

  // Baseboard trim
  const trimMat = new THREE.MeshStandardMaterial({ color: "#ffffff", roughness: 0.4 });
  const trimBack = new THREE.Mesh(new THREE.BoxGeometry(6.26, 0.12, 0.04), trimMat);
  trimBack.position.set(0.06, 0.06, -2.65);
  scene.add(trimBack);

  // 3. Lighting Rig (Daylight / Evening / Studio)
  const hemiLight = new THREE.HemisphereLight(0xffffff, 0xd6cfc2, 0.75);
  scene.add(hemiLight);

  const dirLight = new THREE.DirectionalLight(0xfff5e4, 0.95);
  dirLight.position.set(4.5, 6.5, 4.0);
  dirLight.castShadow = true;
  dirLight.shadow.mapSize.width = 1024;
  dirLight.shadow.mapSize.height = 1024;
  scene.add(dirLight);

  const warmLampLight = new THREE.PointLight(0xffb74d, 0.2, 6);
  warmLampLight.position.set(-1.5, 1.8, -1.0);
  scene.add(warmLampLight);

  function applyLightingMode(mode) {
    if (mode === "evening") {
      scene.background = new THREE.Color("#1e2028");
      hemiLight.intensity = 0.32;
      dirLight.intensity = 0.25;
      warmLampLight.intensity = 1.6;
    } else if (mode === "studio") {
      scene.background = new THREE.Color("#f1f5f9");
      hemiLight.intensity = 1.05;
      dirLight.intensity = 1.1;
      warmLampLight.intensity = 0.1;
    } else {
      scene.background = new THREE.Color("#e8e4dc");
      hemiLight.intensity = 0.78;
      dirLight.intensity = 0.95;
      warmLampLight.intensity = 0.25;
    }
  }

  applyLightingMode(document.getElementById("roomLightingSelect").value);

  // 4. Procedural 3D Furniture Builder (Composite Multi-Part Meshes)
  const furnitureObjects = [];
  let selectedGroup = null;

  function buildFurnitureGroup(type, colorHex) {
    const group = new THREE.Group();
    const mainMat = new THREE.MeshStandardMaterial({ color: colorHex, roughness: 0.55, metalness: 0.1 });
    const woodMat = new THREE.MeshStandardMaterial({ color: "#3d2b1f", roughness: 0.5 });
    const brassMat = new THREE.MeshStandardMaterial({ color: "#d4af37", roughness: 0.25, metalness: 0.85 });

    if (type === "sofa") {
      const base = new THREE.Mesh(new THREE.BoxGeometry(2.1, 0.38, 0.88), mainMat);
      base.position.y = 0.28;
      const back = new THREE.Mesh(new THREE.BoxGeometry(2.1, 0.52, 0.22), mainMat);
      back.position.set(0, 0.68, -0.33);
      const armL = new THREE.Mesh(new THREE.BoxGeometry(0.2, 0.48, 0.88), mainMat);
      armL.position.set(-0.95, 0.48, 0);
      const armR = new THREE.Mesh(new THREE.BoxGeometry(0.2, 0.48, 0.88), mainMat);
      armR.position.set(0.95, 0.48, 0);
      group.add(base, back, armL, armR);
    } else if (type === "chair") {
      const seat = new THREE.Mesh(new THREE.BoxGeometry(0.78, 0.22, 0.76), mainMat);
      seat.position.y = 0.36;
      const backrest = new THREE.Mesh(new THREE.BoxGeometry(0.78, 0.52, 0.18), mainMat);
      backrest.position.set(0, 0.68, -0.29);
      const legGeo = new THREE.CylinderGeometry(0.03, 0.025, 0.3, 12);
      [[-0.3, -0.3], [0.3, -0.3], [-0.3, 0.3], [0.3, 0.3]].forEach(([lx, lz]) => {
        const leg = new THREE.Mesh(legGeo, woodMat);
        leg.position.set(lx, 0.15, lz);
        group.add(leg);
      });
      group.add(seat, backrest);
    } else if (type === "table") {
      const top = new THREE.Mesh(new THREE.CylinderGeometry(0.58, 0.58, 0.06, 32), mainMat);
      top.position.y = 0.42;
      const ped = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.22, 0.4, 20), brassMat);
      ped.position.y = 0.2;
      group.add(top, ped);
    } else if (type === "lamp") {
      const foot = new THREE.Mesh(new THREE.CylinderGeometry(0.2, 0.22, 0.05, 24), brassMat);
      foot.position.y = 0.025;
      const pole = new THREE.Mesh(new THREE.CylinderGeometry(0.02, 0.02, 1.65, 16), brassMat);
      pole.position.y = 0.85;
      const shade = new THREE.Mesh(new THREE.ConeGeometry(0.24, 0.28, 24), mainMat);
      shade.position.set(0.14, 1.62, 0);
      group.add(foot, pole, shade);
    } else if (type === "console") {
      const body = new THREE.Mesh(new THREE.BoxGeometry(1.75, 0.42, 0.44), mainMat);
      body.position.y = 0.34;
      const legL = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.22, 0.38), brassMat);
      legL.position.set(-0.75, 0.11, 0);
      const legR = new THREE.Mesh(new THREE.BoxGeometry(0.06, 0.22, 0.38), brassMat);
      legR.position.set(0.75, 0.11, 0);
      group.add(body, legL, legR);
    } else {
      // Area Rug
      const rug = new THREE.Mesh(new THREE.BoxGeometry(2.9, 0.02, 2.1), mainMat);
      rug.position.y = 0.01;
      group.add(rug);
    }

    group.traverse((child) => {
      if (child.isMesh) {
        child.castShadow = true;
        child.receiveShadow = true;
        if (child.material === mainMat) {
          child.userData.isPrimaryMaterial = true;
        }
      }
    });

    return group;
  }

  function updateBudgetTotal() {
    const total = furnitureObjects.reduce((sum, item) => sum + (item.userData.price || 0), 0);
    const el = document.getElementById("studioTotalBudget");
    if (el) el.textContent = total.toLocaleString("en-US");
  }

  function selectObject(group) {
    selectedGroup = group;
    const label = document.getElementById("selectedObjectLabel");
    if (!group) {
      if (label) label.textContent = isEn ? "Click any 3D piece in the room to select" : "انقر على أي قطعة داخل الغرفة 3D لتحديدها";
      return;
    }
    if (label) {
      label.textContent = (isEn ? "Selected: " : "المحدد حالياً: ") + group.userData.name;
    }
    document.getElementById("objColorPicker").value = group.userData.color;
    document.getElementById("objRotateSlider").value = group.rotation.y;
  }

  function addFurnitureToScene(data) {
    const grp = buildFurnitureGroup(data.type, data.color || "#3b5249");
    grp.position.set(data.x || 0, 0, data.z || 0);
    grp.rotation.y = data.rotY || 0;
    grp.userData = {
      type: data.type,
      name: data.name || data.type,
      color: data.color || "#3b5249",
      price: Number(data.price || 1200)
    };
    scene.add(grp);
    furnitureObjects.push(grp);
    updateBudgetTotal();
    selectObject(grp);
  }

  // Load Initial Saved Scene
  try {
    const initialItems = JSON.parse(mount.dataset.initialScene || "[]");
    initialItems.forEach((item) => addFurnitureToScene(item));
  } catch (e) {}

  // If navigated with ?add=sofa etc.
  const addPreset = mount.dataset.addPreset;
  if (addPreset) {
    addFurnitureToScene({
      type: addPreset,
      name: "New " + addPreset.toUpperCase(),
      color: "#b86b43",
      price: 1650,
      x: 0.4,
      z: 0.6,
      rotY: 0
    });
  }

  // Raycaster for Clicking 3D Objects
  const raycaster = new THREE.Raycaster();
  const pointer = new THREE.Vector2();

  renderer.domElement.addEventListener("pointerdown", (event) => {
    const rect = renderer.domElement.getBoundingClientRect();
    pointer.x = ((event.clientX - rect.left) / rect.width) * 2 - 1;
    pointer.y = -((event.clientY - rect.top) / rect.height) * 2 + 1;

    raycaster.setFromCamera(pointer, camera);
    const meshes = [];
    furnitureObjects.forEach((g) => g.traverse((c) => { if (c.isMesh) meshes.push(c); }));
    const hits = raycaster.intersectObjects(meshes, false);

    if (hits.length > 0) {
      let obj = hits[0].object;
      while (obj.parent && !furnitureObjects.includes(obj)) {
        obj = obj.parent;
      }
      if (furnitureObjects.includes(obj)) {
        selectObject(obj);
      }
    }
  });

  // UI Bindings
  document.querySelectorAll(".add-mesh-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      addFurnitureToScene({
        type: btn.dataset.type,
        name: btn.dataset.name,
        color: btn.dataset.color,
        price: parseFloat(btn.dataset.price),
        x: (Math.random() - 0.5) * 2.2,
        z: (Math.random() - 0.5) * 2.0,
        rotY: 0
      });
      window.showAtelierToast(isEn ? "3D piece added to room" : "تمت إضافة القطعة إلى الغرفة 3D");
    });
  });

  document.getElementById("objColorPicker").addEventListener("input", (e) => {
    if (!selectedGroup) return;
    const newColor = e.target.value;
    selectedGroup.userData.color = newColor;
    selectedGroup.traverse((c) => {
      if (c.isMesh && c.userData.isPrimaryMaterial) {
        c.material.color.set(newColor);
      }
    });
  });

  document.getElementById("objRotateSlider").addEventListener("input", (e) => {
    if (!selectedGroup) return;
    selectedGroup.rotation.y = parseFloat(e.target.value);
  });

  document.querySelectorAll("[data-move]").forEach((btn) => {
    btn.addEventListener("click", () => {
      if (!selectedGroup) return;
      const dir = btn.dataset.move;
      const step = 0.25;
      if (dir === "x+") selectedGroup.position.x = Math.min(2.4, selectedGroup.position.x + step);
      if (dir === "x-") selectedGroup.position.x = Math.max(-2.4, selectedGroup.position.x - step);
      if (dir === "z+") selectedGroup.position.z = Math.min(2.2, selectedGroup.position.z + step);
      if (dir === "z-") selectedGroup.position.z = Math.max(-2.0, selectedGroup.position.z - step);
    });
  });

  document.getElementById("deleteSelectedObjBtn").addEventListener("click", () => {
    if (!selectedGroup) return;
    scene.remove(selectedGroup);
    const idx = furnitureObjects.indexOf(selectedGroup);
    if (idx > -1) furnitureObjects.splice(idx, 1);
    selectObject(null);
    updateBudgetTotal();
  });

  document.getElementById("roomWallColor").addEventListener("input", (e) => {
    wallMat.color.set(e.target.value);
  });

  document.getElementById("roomFloorColor").addEventListener("input", (e) => {
    floorMat.color.set(e.target.value);
  });

  document.getElementById("roomLightingSelect").addEventListener("change", (e) => {
    applyLightingMode(e.target.value);
  });

  document.getElementById("resetCameraBtn").addEventListener("click", () => {
    camera.position.set(4.8, 3.8, 5.2);
    controls.target.set(0, 0.5, 0);
    controls.update();
  });

  // Save 3D Floor Plan to MySQL
  document.getElementById("saveRoomDesignBtn").addEventListener("click", async () => {
    const serialized = furnitureObjects.map((g) => ({
      type: g.userData.type,
      name: g.userData.name,
      color: g.userData.color,
      price: g.userData.price,
      x: Number(g.position.x.toFixed(2)),
      z: Number(g.position.z.toFixed(2)),
      rotY: Number(g.rotation.y.toFixed(2))
    }));
    const total = serialized.reduce((s, i) => s + i.price, 0);

    const res = await fetch("api/designs.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        action: "save",
        room_title: document.getElementById("studioRoomTitle").value.trim(),
        wall_color: document.getElementById("roomWallColor").value,
        floor_color: document.getElementById("roomFloorColor").value,
        lighting_mode: document.getElementById("roomLightingSelect").value,
        scene: serialized,
        total_budget: total
      })
    });
    const data = await res.json();
    if (data.success) {
      window.showAtelierToast(isEn ? "3D Floor Plan Saved (" + data.design_code + ")" : "تم حفظ المخطط ثلاثي الأبعاد (" + data.design_code + ")");
    }
  });

  // Resize Handler
  window.addEventListener("resize", () => {
    const w = mount.clientWidth;
    const h = mount.clientHeight;
    if (w > 0 && h > 0) {
      camera.aspect = w / h;
      camera.updateProjectionMatrix();
      renderer.setSize(w, h);
    }
  });

  // Render Loop
  function animate() {
    requestAnimationFrame(animate);
    controls.update();
    renderer.render(scene, camera);
  }
  animate();
})();
