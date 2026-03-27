<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between">
      <h3 class="text-md font-medium text-slate-900">{{ $t('properties.floor_plan.title') }}</h3>
      <div class="flex gap-2">
        <InkiButton :variant="mode === 'upload' ? 'primary' : 'outline'" size="sm" @click="switchMode('upload')">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"
            />
          </svg>
          {{ $t('properties.floor_plan.upload_image') }}
        </InkiButton>
        <InkiButton :variant="mode === 'draw' ? 'primary' : 'outline'" size="sm" @click="switchMode('draw')">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"
            />
          </svg>
          {{ $t('properties.floor_plan.draw_plan') }}
        </InkiButton>
      </div>
    </div>

    <!-- Upload Mode -->
    <div v-if="mode === 'upload'" class="space-y-4">
      <div
        class="border-2 border-dashed rounded-lg p-8 text-center cursor-pointer transition-colors"
        :class="{
          'border-blue-400 bg-blue-50': isDragOver,
          'border-slate-300 hover:border-slate-400': !isDragOver,
        }"
        @dragover.prevent="isDragOver = true"
        @dragleave.prevent="isDragOver = false"
        @drop.prevent="handleDrop"
        @click="triggerFileInput"
      >
        <input ref="fileInput" type="file" accept="image/*" class="hidden" @change="handleFileSelect" />

        <svg class="w-12 h-12 text-slate-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
          />
        </svg>
        <p class="text-lg font-medium text-slate-700 mb-2">
          {{
            isDragOver
              ? $t('properties.floor_plan.drop_floor_plan_here')
              : $t('properties.floor_plan.upload_floor_plan')
          }}
        </p>
        <p class="text-sm text-slate-500">
          {{ $t('properties.floor_plan.drag_and_drop') }}
        </p>
        <p class="text-xs text-slate-400 mt-2">
          {{ $t('properties.floor_plan.supported_formats') }}
        </p>
      </div>

      <!-- Uploaded Image Preview -->
      <div v-if="uploadedImage" class="relative bg-white border border-slate-200 rounded-lg overflow-hidden">
        <img :src="uploadedImage" alt="Floor Plan" class="w-full h-auto" />
        <div class="absolute top-2 right-2">
          <InkiButton size="sm" color="red" variant="solid" icon="i-lucide-trash-2" @click="clearUploadedImage" />
        </div>
      </div>
    </div>

    <!-- Draw Mode -->
    <div v-else-if="mode === 'draw'" class="fixed inset-0 z-50">
      <!-- Close Button (Top Right) -->
      <div class="fixed top-6 right-6 z-[60]">
        <InkiButton
          variant="ghost"
          size="sm"
          class="bg-white/90 backdrop-blur-md hover:bg-white shadow-lg"
          @click="closeEditor"
        >
          <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
          Bezárás
        </InkiButton>
      </div>

      <!-- Canvas Container -->
      <div ref="canvasContainer" class="relative bg-slate-100 overflow-hidden w-full h-full">
        <!-- Floating Level Selector -->
        <div class="fixed top-6 left-1/2 transform -translate-x-1/2 z-50">
          <div class="p-3">
            <div class="flex items-center gap-3">
              <!-- Floor Dropdown Button -->
              <InkiButton
                ref="levelsButton"
                variant="ghost"
                size="sm"
                class="bg-white/30 backdrop-blur-md"
                @click="showLevelsMenu = !showLevelsMenu"
              >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"
                  />
                </svg>
                {{ levels.find((l) => l.id === currentLevel)?.name || 'Földszint' }}
              </InkiButton>

              <!-- Add Floor Button -->
              <InkiButton
                variant="ghost"
                size="sm"
                color="green"
                class="bg-white/30 backdrop-blur-md"
                @click="addNewLevel"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
              </InkiButton>
            </div>
          </div>
        </div>
        <client-only>
          <v-stage
            ref="stage"
            :config="stageConfig"
            @mousedown="handleStageMouseDown"
            @mousemove="handleMouseMove"
            @mouseup="handleMouseUp"
            @wheel="handleWheel"
          >
            <v-layer ref="mainLayer">
              <!-- Background rectangle -->
              <v-rect
                :config="{
                  x: 0,
                  y: 0,
                  width: stageConfig.width,
                  height: stageConfig.height,
                  fill: '#f1f5f9',
                  listening: false,
                }"
              />

              <!-- Grid Dots -->
              <template v-for="(dot, index) in gridDots" :key="`grid-dot-${index}`">
                <v-circle
                  :config="{
                    x: dot.x,
                    y: dot.y,
                    radius: 0.5,
                    fill: '#000000',
                    opacity: 0.7,
                    listening: false,
                  }"
                />
              </template>

              <!-- Closed room shapes (white background) -->
              <template v-for="(room, index) in closedRooms" :key="`room-${index}`">
                <v-line
                  :config="{
                    points: room.points,
                    closed: true,
                    fill: '#ffffff',
                    stroke: 'transparent',
                    strokeWidth: 0,
                    listening: false,
                  }"
                />
                <!-- Room area label -->
                <v-text
                  :config="{
                    x: room.centroid.x,
                    y: room.centroid.y,
                    text: `${(room.area / (PIXELS_PER_METER * PIXELS_PER_METER)).toFixed(2)} m²`,
                    fontSize: 16,
                    fill: '#64748b',
                    fontFamily: 'Arial, sans-serif',
                    fontStyle: 'bold',
                    align: 'center',
                    verticalAlign: 'middle',
                    offsetX: 30,
                    offsetY: 8,
                    listening: false,
                  }"
                />
              </template>

              <!-- Drawn Shapes (filtered by current level) -->
              <template v-for="(shape, index) in shapesOnCurrentLevel" :key="`shape-${index}`">
                <!-- Wall -->
                <v-line
                  v-if="shape.shape.type === 'wall'"
                  :ref="(el) => setShapeRef(el, shape.originalIndex)"
                  :config="{
                    id: `shape-${shape.originalIndex}`,
                    points: shape.shape.points,
                    stroke: selectedShapeIndex === shape.originalIndex ? '#ef4444' : '#1e293b',
                    strokeWidth: 6,
                    lineCap: 'round',
                    lineJoin: 'round',
                    draggable: drawingTool === 'select' && !isWallConnected(shape.originalIndex),
                    hitStrokeWidth: 12,
                  }"
                  @click="() => selectShape(shape.originalIndex)"
                  @dragstart="(e) => handleWallDragStart(e, shape.originalIndex)"
                  @dragmove="(e) => handleWallDragMove(e, shape.originalIndex)"
                  @dragend="(e) => handleShapeDragEnd(e, shape.originalIndex)"
                />

                <!-- Door (architectural symbol with arc) -->
                <template v-if="shape.shape.type === 'door'">
                  <!-- Door frame line (the wall opening) -->
                  <v-line
                    :ref="(el) => setShapeRef(el, shape.originalIndex)"
                    :config="{
                      id: `shape-${shape.originalIndex}`,
                      points: shape.shape.points,
                      stroke: selectedShapeIndex === shape.originalIndex ? '#ef4444' : '#1e293b',
                      strokeWidth: 3,
                      lineCap: 'butt',
                      draggable: drawingTool === 'select',
                      hitStrokeWidth: 12,
                    }"
                    @click="() => selectShape(shape.originalIndex)"
                    @dragend="(e) => handleShapeDragEnd(e, shape.originalIndex)"
                  />
                  <!-- Door swing arc -->
                  <v-arc
                    :config="{
                      x: shape.shape.points![0],
                      y: shape.shape.points![1],
                      innerRadius: 0,
                      outerRadius: Math.sqrt(
                        Math.pow(shape.shape.points![2] - shape.shape.points![0], 2) +
                          Math.pow(shape.shape.points![3] - shape.shape.points![1], 2)
                      ),
                      angle: 90,
                      rotation:
                        (Math.atan2(
                          shape.shape.points![3] - shape.shape.points![1],
                          shape.shape.points![2] - shape.shape.points![0]
                        ) *
                          180) /
                        Math.PI,
                      stroke: selectedShapeIndex === shape.originalIndex ? '#ef4444' : '#8b5cf6',
                      strokeWidth: 2,
                      listening: false,
                    }"
                  />
                  <!-- Door panel line -->
                  <v-line
                    :config="{
                      points: shape.shape.points,
                      stroke: selectedShapeIndex === shape.originalIndex ? '#ef4444' : '#8b5cf6',
                      strokeWidth: 2,
                      lineCap: 'round',
                      listening: false,
                    }"
                  />
                </template>

                <!-- Window (architectural symbol with double lines along wall) -->
                <template v-if="shape.shape.type === 'window' && shape.shape.points">
                  <!-- Main window line (outer) -->
                  <v-line
                    :ref="(el) => setShapeRef(el, shape.originalIndex)"
                    :config="{
                      id: `shape-${shape.originalIndex}`,
                      points: shape.shape.points,
                      stroke: selectedShapeIndex === shape.originalIndex ? '#ef4444' : '#1e293b',
                      strokeWidth: 6,
                      lineCap: 'butt',
                      draggable: drawingTool === 'select',
                      hitStrokeWidth: 12,
                    }"
                    @click="() => selectShape(shape.originalIndex)"
                    @dragend="(e) => handleShapeDragEnd(e, shape.originalIndex)"
                  />
                  <!-- Inner window line (parallel offset for double-line effect) -->
                  <v-line
                    :config="{
                      points: (() => {
                        const [x1, y1, x2, y2] = shape.shape.points
                        const angle = Math.atan2(y2 - y1, x2 - x1)
                        const perpAngle = angle + Math.PI / 2
                        const offset = 4
                        return [
                          x1 + Math.cos(perpAngle) * offset,
                          y1 + Math.sin(perpAngle) * offset,
                          x2 + Math.cos(perpAngle) * offset,
                          y2 + Math.sin(perpAngle) * offset,
                        ]
                      })(),
                      stroke: selectedShapeIndex === shape.originalIndex ? '#ef4444' : '#3b82f6',
                      strokeWidth: 4,
                      lineCap: 'butt',
                      listening: false,
                    }"
                  />
                  <!-- Window panes (vertical dividers at thirds) -->
                  <template
                    v-if="
                      Math.sqrt(
                        Math.pow(shape.shape.points[2] - shape.shape.points[0], 2) +
                          Math.pow(shape.shape.points[3] - shape.shape.points[1], 2)
                      ) > 30
                    "
                  >
                    <v-line
                      v-for="i in [1, 2]"
                      :key="`pane-${i}`"
                      :config="{
                        points: (() => {
                          const [x1, y1, x2, y2] = shape.shape.points
                          const t = i / 3
                          const midX = x1 + (x2 - x1) * t
                          const midY = y1 + (y2 - y1) * t
                          const angle = Math.atan2(y2 - y1, x2 - x1)
                          const perpAngle = angle + Math.PI / 2
                          const offset = 4
                          return [midX, midY, midX + Math.cos(perpAngle) * offset, midY + Math.sin(perpAngle) * offset]
                        })(),
                        stroke: selectedShapeIndex === shape.originalIndex ? '#ef4444' : '#3b82f6',
                        strokeWidth: 1,
                        listening: false,
                      }"
                    />
                  </template>
                </template>

                <!-- Text -->
                <v-text
                  v-else-if="shape.shape.type === 'text'"
                  :ref="(el) => setShapeRef(el, shape.originalIndex)"
                  :config="{
                    id: `shape-${shape.originalIndex}`,
                    x: shape.shape.x,
                    y: shape.shape.y,
                    text: shape.shape.text || 'Text',
                    fontSize: shape.shape.fontSize || 16,
                    fill: selectedShapeIndex === shape.originalIndex ? '#ef4444' : '#000000',
                    draggable: drawingTool === 'select',
                    rotation: shape.shape.rotation || 0,
                  }"
                  @click="() => selectShape(shape.originalIndex)"
                  @dragend="(e) => handleShapeDragEnd(e, shape.originalIndex)"
                  @dblclick="() => editText(shape.originalIndex)"
                />

                <!-- Objects (Furniture/Fixtures) -->
                <v-rect
                  v-else-if="
                    ['bed', 'table', 'chair', 'bathtub', 'toilet', 'sink', 'stove', 'sofa'].includes(shape.shape.type)
                  "
                  :ref="(el) => setShapeRef(el, shape.originalIndex)"
                  :config="{
                    id: `shape-${shape.originalIndex}`,
                    x: shape.shape.x,
                    y: shape.shape.y,
                    width: shape.shape.width,
                    height: shape.shape.height,
                    fill: getObjectColor(shape.shape.type),
                    stroke: selectedShapeIndex === shape.originalIndex ? '#ef4444' : '#475569',
                    strokeWidth: selectedShapeIndex === shape.originalIndex ? 3 : 2,
                    draggable: drawingTool === 'select',
                    rotation: shape.shape.rotation || 0,
                  }"
                  @click="() => selectShape(shape.originalIndex)"
                  @dragend="(e) => handleShapeDragEnd(e, shape.originalIndex)"
                />

                <!-- Object Label -->
                <v-text
                  v-if="
                    ['bed', 'table', 'chair', 'bathtub', 'toilet', 'sink', 'stove', 'sofa'].includes(shape.shape.type)
                  "
                  :config="{
                    x: shape.shape.x! + shape.shape.width! / 2,
                    y: shape.shape.y! + shape.shape.height! / 2 - 8,
                    text: shape.shape.type.charAt(0).toUpperCase() + shape.shape.type.slice(1),
                    fontSize: 12,
                    fill: '#ffffff',
                    align: 'center',
                    verticalAlign: 'middle',
                    offsetX: 20,
                    listening: false,
                  }"
                />

                <!-- Door dimension line and label -->
                <template v-if="shape.shape.type === 'door' && shape.shape.points">
                  <!-- Distance line -->
                  <v-line
                    :config="{
                      points: shape.shape.points,
                      stroke: '#8b5cf6',
                      strokeWidth: 1,
                      dash: [4, 4],
                      listening: false,
                      opacity: 0.6,
                    }"
                  />
                  <!-- Distance label -->
                  <v-text
                    :config="{
                      x: (shape.shape.points[0] + shape.shape.points[2]) / 2,
                      y: (shape.shape.points[1] + shape.shape.points[3]) / 2 - 15,
                      text: calculateDistance(
                        shape.shape.points[0],
                        shape.shape.points[1],
                        shape.shape.points[2],
                        shape.shape.points[3]
                      ),
                      fontSize: 11,
                      fill: '#8b5cf6',
                      fontFamily: 'Arial, sans-serif',
                      fontStyle: 'bold',
                      align: 'center',
                      offsetX: 20,
                      listening: false,
                    }"
                  />
                </template>

                <!-- Window dimension line and label -->
                <template v-if="shape.shape.type === 'window' && shape.shape.points">
                  <!-- Dimension line -->
                  <v-line
                    :config="{
                      points: shape.shape.points,
                      stroke: '#3b82f6',
                      strokeWidth: 1,
                      dash: [4, 4],
                      listening: false,
                      opacity: 0.6,
                    }"
                  />
                  <!-- Dimension label -->
                  <v-text
                    :config="{
                      x: (shape.shape.points[0] + shape.shape.points[2]) / 2,
                      y: (shape.shape.points[1] + shape.shape.points[3]) / 2 - 15,
                      text: calculateDistance(
                        shape.shape.points[0],
                        shape.shape.points[1],
                        shape.shape.points[2],
                        shape.shape.points[3]
                      ),
                      fontSize: 11,
                      fill: '#3b82f6',
                      fontFamily: 'Arial, sans-serif',
                      fontStyle: 'bold',
                      align: 'center',
                      offsetX: 20,
                      listening: false,
                    }"
                  />
                </template>

                <!-- Object dimensions label -->
                <v-text
                  v-if="
                    ['bed', 'table', 'chair', 'bathtub', 'toilet', 'sink', 'stove', 'sofa'].includes(shape.shape.type)
                  "
                  :config="{
                    x: shape.shape.x! + shape.shape.width! / 2,
                    y: shape.shape.y! + shape.shape.height! / 2 + 8,
                    text: `${(Math.abs(shape.shape.width!) / PIXELS_PER_METER).toFixed(2)}m × ${(Math.abs(shape.shape.height!) / PIXELS_PER_METER).toFixed(2)}m`,
                    fontSize: 10,
                    fill: '#475569',
                    fontFamily: 'Arial, sans-serif',
                    fontStyle: 'bold',
                    align: 'center',
                    offsetX: 30,
                    listening: false,
                  }"
                />
              </template>

              <!-- Wall points (when drawing walls) -->
              <v-circle
                v-for="(point, index) in wallPointsArray"
                :key="`wall-point-${index}`"
                :config="{
                  x: point.x,
                  y: point.y,
                  radius: 5,
                  fill: '#ef4444',
                  stroke: '#ffffff',
                  strokeWidth: 2,
                  listening: false,
                }"
              />

              <!-- Wall lines connecting points -->
              <v-line
                v-if="wallPoints.length >= 2"
                :config="{
                  points: wallPoints,
                  stroke: '#1e293b',
                  strokeWidth: 6,
                  lineCap: 'round',
                  lineJoin: 'round',
                  listening: false,
                }"
              />

              <!-- Preview line from last point to cursor -->
              <v-line
                v-if="wallPoints.length >= 2 && currentWallPreview"
                :config="{
                  points: currentWallPreview,
                  stroke: '#1e293b',
                  strokeWidth: 6,
                  lineCap: 'round',
                  dash: [5, 5],
                  listening: false,
                }"
              />

              <!-- Distance measurement label -->
              <v-text
                v-if="wallPoints.length >= 2 && currentWallPreview"
                :config="{
                  x: (currentWallPreview[0] + currentWallPreview[2]) / 2,
                  y: (currentWallPreview[1] + currentWallPreview[3]) / 2 - 20,
                  text: calculateDistance(
                    currentWallPreview[0],
                    currentWallPreview[1],
                    currentWallPreview[2],
                    currentWallPreview[3]
                  ),
                  fontSize: 16,
                  fill: '#000000',
                  fontFamily: 'Arial, sans-serif',
                  fontStyle: 'bold',
                  align: 'center',
                  offsetX: 30,
                  padding: 4,
                  listening: false,
                }"
              />

              <!-- Snap indicator -->
              <v-circle
                v-if="snapIndicator"
                :config="{
                  x: snapIndicator.x,
                  y: snapIndicator.y,
                  radius: 8,
                  stroke: '#10b981',
                  strokeWidth: 3,
                  fill: 'rgba(16, 185, 129, 0.2)',
                  listening: false,
                }"
              />

              <!-- Alignment guide lines -->
              <v-line
                v-for="(guide, index) in alignmentGuides"
                :key="`guide-${index}`"
                :config="{
                  points:
                    guide.type === 'horizontal'
                      ? [0, guide.position, stageConfig.width, guide.position]
                      : [guide.position, 0, guide.position, stageConfig.height],
                  stroke: '#f59e0b',
                  strokeWidth: 1,
                  dash: [8, 4],
                  listening: false,
                  opacity: 0.7,
                }"
              />

              <!-- Hover measurements (before starting a wall) -->
              <template v-for="(measurement, index) in hoverMeasurements" :key="`hover-measure-${index}`">
                <!-- Measurement line -->
                <v-line
                  :config="{
                    points: [measurement.x1, measurement.y1, measurement.x2, measurement.y2],
                    stroke: '#6366f1',
                    strokeWidth: 1,
                    dash: [4, 4],
                    listening: false,
                    opacity: 0.6,
                  }"
                />
                <!-- Measurement label -->
                <v-text
                  :config="{
                    x: (measurement.x1 + measurement.x2) / 2,
                    y: (measurement.y1 + measurement.y2) / 2 - 12,
                    text: measurement.distance,
                    fontSize: 12,
                    fill: '#6366f1',
                    fontFamily: 'Arial, sans-serif',
                    fontStyle: 'bold',
                    align: 'center',
                    offsetX: 20,
                    listening: false,
                  }"
                />
              </template>

              <!-- Current drawing shape - Door (while drawing) -->
              <template v-if="isDrawing && currentShape && drawingTool === 'door' && currentShape.points">
                <!-- Door frame line -->
                <v-line
                  :config="{
                    points: currentShape.points,
                    stroke: '#1e293b',
                    strokeWidth: 3,
                    lineCap: 'butt',
                    dash: [5, 5],
                    listening: false,
                  }"
                />
                <!-- Door swing arc preview -->
                <v-arc
                  :config="{
                    x: currentShape.points[0],
                    y: currentShape.points[1],
                    innerRadius: 0,
                    outerRadius: Math.sqrt(
                      Math.pow(currentShape.points[2] - currentShape.points[0], 2) +
                        Math.pow(currentShape.points[3] - currentShape.points[1], 2)
                    ),
                    angle: 90,
                    rotation:
                      (Math.atan2(
                        currentShape.points[3] - currentShape.points[1],
                        currentShape.points[2] - currentShape.points[0]
                      ) *
                        180) /
                      Math.PI,
                    stroke: '#8b5cf6',
                    strokeWidth: 2,
                    dash: [5, 5],
                    listening: false,
                  }"
                />
                <!-- Door panel line preview -->
                <v-line
                  :config="{
                    points: currentShape.points,
                    stroke: '#8b5cf6',
                    strokeWidth: 2,
                    lineCap: 'round',
                    dash: [5, 5],
                    listening: false,
                  }"
                />
              </template>

              <!-- Door measurement line and label (while drawing) -->
              <template v-if="isDrawing && currentShape && drawingTool === 'door' && currentShape.points">
                <!-- Distance line -->
                <v-line
                  :config="{
                    points: currentShape.points,
                    stroke: '#8b5cf6',
                    strokeWidth: 1,
                    dash: [4, 4],
                    listening: false,
                    opacity: 0.6,
                  }"
                />
                <!-- Distance label -->
                <v-text
                  :config="{
                    x: (currentShape.points[0] + currentShape.points[2]) / 2,
                    y: (currentShape.points[1] + currentShape.points[3]) / 2 - 15,
                    text: calculateDistance(
                      currentShape.points[0],
                      currentShape.points[1],
                      currentShape.points[2],
                      currentShape.points[3]
                    ),
                    fontSize: 11,
                    fill: '#8b5cf6',
                    fontFamily: 'Arial, sans-serif',
                    fontStyle: 'bold',
                    align: 'center',
                    offsetX: 20,
                    listening: false,
                  }"
                />
              </template>

              <!-- Current drawing shape - Window (while drawing) -->
              <template v-if="isDrawing && currentShape && drawingTool === 'window' && currentShape.points">
                <!-- Main window line preview -->
                <v-line
                  :config="{
                    points: currentShape.points,
                    stroke: '#1e293b',
                    strokeWidth: 6,
                    lineCap: 'butt',
                    dash: [5, 5],
                    listening: false,
                  }"
                />
                <!-- Inner window line preview -->
                <v-line
                  :config="{
                    points: (() => {
                      const [x1, y1, x2, y2] = currentShape.points
                      const angle = Math.atan2(y2 - y1, x2 - x1)
                      const perpAngle = angle + Math.PI / 2
                      const offset = 4
                      return [
                        x1 + Math.cos(perpAngle) * offset,
                        y1 + Math.sin(perpAngle) * offset,
                        x2 + Math.cos(perpAngle) * offset,
                        y2 + Math.sin(perpAngle) * offset,
                      ]
                    })(),
                    stroke: '#3b82f6',
                    strokeWidth: 4,
                    lineCap: 'butt',
                    dash: [5, 5],
                    listening: false,
                  }"
                />
              </template>

              <!-- Objects while drawing -->
              <v-rect
                v-if="
                  isDrawing &&
                  currentShape &&
                  ['bed', 'table', 'chair', 'bathtub', 'toilet', 'sink', 'stove', 'sofa'].includes(drawingTool)
                "
                :config="{
                  x: currentShape.x,
                  y: currentShape.y,
                  width: currentShape.width,
                  height: currentShape.height,
                  fill: getObjectColor(drawingTool),
                  stroke: '#3b82f6',
                  strokeWidth: 2,
                  dash: [5, 5],
                  listening: false,
                }"
              />

              <!-- Window dimension line and label (while drawing) -->
              <template v-if="isDrawing && currentShape && drawingTool === 'window' && currentShape.points">
                <!-- Dimension line -->
                <v-line
                  :config="{
                    points: currentShape.points,
                    stroke: '#3b82f6',
                    strokeWidth: 1,
                    dash: [4, 4],
                    listening: false,
                    opacity: 0.6,
                  }"
                />
                <!-- Dimension label -->
                <v-text
                  :config="{
                    x: (currentShape.points[0] + currentShape.points[2]) / 2,
                    y: (currentShape.points[1] + currentShape.points[3]) / 2 - 15,
                    text: calculateDistance(
                      currentShape.points[0],
                      currentShape.points[1],
                      currentShape.points[2],
                      currentShape.points[3]
                    ),
                    fontSize: 11,
                    fill: '#3b82f6',
                    fontFamily: 'Arial, sans-serif',
                    fontStyle: 'bold',
                    align: 'center',
                    offsetX: 20,
                    listening: false,
                  }"
                />
              </template>

              <!-- Wall endpoint handles (for dragging endpoints) -->
              <template
                v-if="
                  selectedShapeIndex !== null &&
                  drawingTool === 'select' &&
                  shapes[selectedShapeIndex]?.type === 'wall' &&
                  shapes[selectedShapeIndex]?.points
                "
              >
                <!-- Start endpoint -->
                <v-circle
                  :config="{
                    x: shapes[selectedShapeIndex].points[0],
                    y: shapes[selectedShapeIndex].points[1],
                    radius: 8,
                    fill: '#ef4444',
                    stroke: '#ffffff',
                    strokeWidth: 2,
                    draggable: true,
                    hitStrokeWidth: 4,
                  }"
                  @dragmove="(e) => handleWallEndpointDrag(e, selectedShapeIndex, 0)"
                  @dragend="() => emitCanvasData()"
                />
                <!-- End endpoint -->
                <v-circle
                  :config="{
                    x: shapes[selectedShapeIndex].points[2],
                    y: shapes[selectedShapeIndex].points[3],
                    radius: 8,
                    fill: '#ef4444',
                    stroke: '#ffffff',
                    strokeWidth: 2,
                    draggable: true,
                    hitStrokeWidth: 4,
                  }"
                  @dragmove="(e) => handleWallEndpointDrag(e, selectedShapeIndex, 2)"
                  @dragend="() => emitCanvasData()"
                />
              </template>

              <!-- Transformer for non-wall selected shapes -->
              <v-transformer
                v-if="
                  selectedShapeIndex !== null && drawingTool === 'select' && shapes[selectedShapeIndex]?.type !== 'wall'
                "
                ref="transformer"
                :config="{
                  enabledAnchors: [
                    'top-left',
                    'top-right',
                    'bottom-left',
                    'bottom-right',
                    'middle-left',
                    'middle-right',
                  ],
                  borderStroke: '#ef4444',
                  anchorStroke: '#ef4444',
                  anchorFill: '#ffffff',
                  anchorSize: 8,
                  borderStrokeWidth: 2,
                  rotateEnabled: false,
                }"
              />
            </v-layer>
          </v-stage>
        </client-only>
      </div>

      <!-- Floating Bottom Controls -->
      <div class="fixed bottom-6 left-1/2 transform -translate-x-1/2 z-50 flex gap-3">
        <!-- Main Drawing Tools -->
        <div class="bg-white/10 backdrop-blur-md rounded-3xl shadow-2xl border border-slate-200 p-4">
          <div class="flex items-center gap-4">
            <!-- Drawing Tools -->
            <InkiButton
              :variant="drawingTool === 'select' ? 'primary' : 'outline'"
              size="sm"
              @click="drawingTool = 'select'"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"
                />
              </svg>
            </InkiButton>
            <InkiButton
              :variant="drawingTool === 'wall' ? 'primary' : 'outline'"
              size="sm"
              @click="drawingTool = 'wall'"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" />
              </svg>
            </InkiButton>
            <InkiButton
              :variant="drawingTool === 'door' ? 'primary' : 'outline'"
              size="sm"
              @click="drawingTool = 'door'"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
                />
              </svg>
            </InkiButton>
            <InkiButton
              :variant="drawingTool === 'window' ? 'primary' : 'outline'"
              size="sm"
              @click="drawingTool = 'window'"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"
                />
              </svg>
            </InkiButton>
            <InkiButton
              :variant="drawingTool === 'text' ? 'primary' : 'outline'"
              size="sm"
              @click="drawingTool = 'text'"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                />
              </svg>
            </InkiButton>

            <!-- Objects Dropdown -->
            <div class="relative">
              <InkiButton
                ref="objectsButton"
                :variant="
                  ['bed', 'table', 'chair', 'bathtub', 'toilet', 'sink', 'stove', 'sofa'].includes(drawingTool)
                    ? 'primary'
                    : 'outline'
                "
                size="sm"
                @click="showObjectsMenu = !showObjectsMenu"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                  />
                </svg>
              </InkiButton>
            </div>

            <!-- Divider -->
            <div class="h-8 w-px bg-slate-200" />

            <!-- Zoom Controls -->
            <div class="flex items-center gap-2">
              <InkiButton variant="ghost" size="sm" :disabled="zoom <= 0.5" @click="zoomOut">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM13 10H7"
                  />
                </svg>
              </InkiButton>
              <span class="text-sm text-slate-600 min-w-[60px] text-center font-medium"
                >{{ Math.round(zoom * 100) }}%</span
              >
              <InkiButton variant="ghost" size="sm" :disabled="zoom >= 3" @click="zoomIn">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"
                  />
                </svg>
              </InkiButton>
              <InkiButton variant="ghost" size="sm" @click="resetZoom">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"
                  />
                </svg>
              </InkiButton>
            </div>
          </div>
        </div>

        <!-- Actions Container -->
        <div class="bg-white/30 backdrop-blur-md rounded-2xl shadow-2xl border border-slate-200 p-4">
          <div class="flex items-center gap-2">
            <!-- Finish Wall Button -->
            <InkiButton v-if="wallPoints.length >= 4" variant="primary" size="sm" color="green" @click="finishWall">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
            </InkiButton>
            <!-- Cancel Wall Button -->
            <InkiButton v-if="wallPoints.length >= 2" variant="ghost" size="sm" @click="cancelWall">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </InkiButton>
            <!-- Delete Selected Button -->
            <InkiButton
              v-if="selectedShapeIndex !== null"
              variant="primary"
              size="sm"
              color="red"
              @click="deleteSelectedShape"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                />
              </svg>
            </InkiButton>
            <!-- Undo Button -->
            <InkiButton variant="ghost" size="sm" :disabled="shapes.length === 0" @click="undoLastAction">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"
                />
              </svg>
            </InkiButton>
            <!-- Clear All Button -->
            <InkiButton variant="ghost" size="sm" color="red" @click="clearCanvas">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                />
              </svg>
            </InkiButton>
          </div>
        </div>
      </div>
    </div>

    <!-- Text Input Modal -->
    <div
      v-if="showTextInput"
      class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
      @click="closeTextInput"
    >
      <div class="bg-white rounded-lg p-6 w-96" @click.stop>
        <h3 class="text-lg font-semibold mb-4">{{ $t('properties.floor_plan.text_dialog.title') }}</h3>
        <input
          v-model="textInputValue"
          type="text"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          :placeholder="$t('properties.floor_plan.text_dialog.placeholder')"
          autofocus
          @keyup.enter="submitText"
        />
        <div class="flex justify-end gap-2 mt-4">
          <InkiButton variant="ghost" size="sm" @click="closeTextInput">
            {{ $t('properties.floor_plan.text_dialog.cancel') }}
          </InkiButton>
          <InkiButton variant="primary" size="sm" @click="submitText">
            {{ $t('properties.floor_plan.text_dialog.add_text') }}
          </InkiButton>
        </div>
      </div>
    </div>

    <!-- Objects Menu Dropdown (outside toolbar for proper backdrop-blur) -->
    <Teleport to="body">
      <div
        v-if="showObjectsMenu && mode === 'draw'"
        class="fixed bottom-[95px] left-[calc(50%-80px)] z-[60] p-2 flex flex-col gap-y-2 min-w-[150px]"
      >
        <button
          v-for="obj in objectTypes"
          :key="obj.id"
          class="w-full px-4 py-3 text-left text-sm bg-white/20 border border-white/60 hover:bg-black/30 hover:text-white hover:border-black/50 flex items-center gap-2 rounded-3xl transition-colors text-slate-700 backdrop-blur-md"
          @click="selectObject(obj.id)"
        >
          <Icon :name="obj.icon" class="w-4 h-4" />
          {{ $t(`properties.floor_plan.tools.${obj.id}`) }}
        </button>
      </div>
    </Teleport>

    <!-- Levels Menu Dropdown (outside toolbar for proper backdrop-blur) -->
    <Teleport to="body">
      <div
        v-if="showLevelsMenu && mode === 'draw'"
        class="fixed top-[90px] left-[calc(50%-75px)] z-[60] p-2 flex flex-col gap-y-2 min-w-[180px]"
      >
        <button
          v-for="level in levels"
          :key="level.id"
          class="w-full px-4 py-3 text-left text-sm bg-white/20 border border-white/60 hover:bg-black/30 hover:text-white hover:border-black/50 flex items-center gap-2 rounded-3xl transition-colors text-slate-700 backdrop-blur-md"
          :class="{ 'bg-black/20 border-black/50': currentLevel === level.id }"
          @click="selectLevel(level.id)"
        >
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM14 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zM14 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z"
            />
          </svg>
          {{ level.name }}
        </button>
      </div>
    </Teleport>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, watch, nextTick } from 'vue'

const { t } = useI18n()

interface Shape {
  type:
    | 'wall'
    | 'door'
    | 'window'
    | 'text'
    | 'bed'
    | 'table'
    | 'chair'
    | 'bathtub'
    | 'toilet'
    | 'sink'
    | 'stove'
    | 'sofa'
  points?: number[]
  x?: number
  y?: number
  width?: number
  height?: number
  text?: string
  fontSize?: number
  rotation?: number
  level?: number
  wallAngle?: number // For windows: the angle of the wall they're on
}

const props = defineProps<{
  modelValue?: string | File
}>()

const emit = defineEmits<{
  'update:modelValue': [value: string | File | null]
  change: [value: string | File | null]
}>()

// State
const mode = ref<'upload' | 'draw'>('upload')
const fileInput = ref<HTMLInputElement>()
const isDragOver = ref(false)
const uploadedImage = ref<string | null>(null)

// Drawing state
const drawingTool = ref<
  | 'select'
  | 'wall'
  | 'door'
  | 'window'
  | 'text'
  | 'bed'
  | 'table'
  | 'chair'
  | 'bathtub'
  | 'toilet'
  | 'sink'
  | 'stove'
  | 'sofa'
>('wall')
const isDrawing = ref(false)
const shapes = ref<Shape[]>([])
const currentShape = ref<Shape | null>(null)
const stage = ref()
const mainLayer = ref()
const transformer = ref()
const selectedShapeIndex = ref<number | null>(null)
const shapeRefs = ref<Map<number, { getNode: () => Record<string, (...args: unknown[]) => unknown> }>>(new Map())
const canvasContainer = ref<HTMLDivElement>()
const canvasWidth = ref(800)
const canvasHeight = ref(600)

// Zoom state
const zoom = ref(1) // 1 = 100%, 1.5 = 150%, etc.
const stagePosition = ref({ x: 0, y: 0 })
const pan = ref({ x: 0, y: 0 })

// Wall drawing state (point-based)
const wallPoints = ref<number[]>([])
const _isDrawingWall = ref(false)

// Text input state
const showTextInput = ref(false)
const textInputValue = ref('')
const textInputPosition = ref({ x: 0, y: 0 })

// Objects menu state
const showObjectsMenu = ref(false)

// Levels menu state
const showLevelsMenu = ref(false)

// Object types with their icons
const objectTypes = [
  { id: 'bed', icon: 'i-lucide-bed' },
  { id: 'table', icon: 'i-lucide-table-2' },
  { id: 'chair', icon: 'i-lucide-armchair' },
  { id: 'sofa', icon: 'i-lucide-sofa' },
  { id: 'bathtub', icon: 'i-lucide-bath' },
  { id: 'toilet', icon: 'i-lucide-circle' },
  { id: 'sink', icon: 'i-lucide-droplet' },
  { id: 'stove', icon: 'i-lucide-square' },
]

// Keyboard state
const isShiftPressed = ref(false)

// Level/Floor state
const currentLevel = ref(0) // 0-indexed: 0 = Ground floor, 1 = First floor, etc.
const levels = ref([{ id: 0, name: 'Földszint' }]) // Available levels

const SNAP_THRESHOLD = 30 // For mid-wall snapping
const ENDPOINT_SNAP_THRESHOLD = 60 // For endpoint/corner snapping - increased for easier connections
const PIXELS_PER_METER = 50 // 50 pixels = 1 meter, so 20px grid = 40cm (double the meters shown)

const stageConfig = computed(() => ({
  width: canvasWidth.value,
  height: canvasHeight.value,
  scaleX: zoom.value,
  scaleY: zoom.value,
  x: stagePosition.value.x,
  y: stagePosition.value.y,
  draggable: drawingTool.value === 'select' && selectedShapeIndex.value === null,
}))

// Helper function to calculate distance in meters
const calculateDistance = (x1: number, y1: number, x2: number, y2: number): string => {
  const pixels = Math.sqrt(Math.pow(x2 - x1, 2) + Math.pow(y2 - y1, 2))
  const meters = (pixels / PIXELS_PER_METER).toFixed(2)
  return `${meters} m`
}

// Grid dots
const gridDots = computed(() => {
  const dots: Array<{ x: number; y: number }> = []
  const gridSize = 20

  // Create dots at grid intersections
  for (let x = 0; x <= canvasWidth.value; x += gridSize) {
    for (let y = 0; y <= canvasHeight.value; y += gridSize) {
      dots.push({ x, y })
    }
  }

  return dots
})

// Wall points as array of {x, y} objects for rendering circles
const wallPointsArray = computed(() => {
  const points: Array<{ x: number; y: number }> = []
  for (let i = 0; i < wallPoints.value.length; i += 2) {
    points.push({
      x: wallPoints.value[i],
      y: wallPoints.value[i + 1],
    })
  }
  return points
})

// Shapes filtered by current level
const shapesOnCurrentLevel = computed(() => {
  return shapes.value
    .map((shape, originalIndex) => ({ shape, originalIndex }))
    .filter(({ shape }) => (shape.level ?? 0) === currentLevel.value)
})

// Helper function to calculate polygon area using Shoelace formula
const calculatePolygonArea = (points: number[]): number => {
  let area = 0
  const n = points.length / 2

  for (let i = 0; i < n; i++) {
    const j = (i + 1) % n
    const xi = points[i * 2]
    const yi = points[i * 2 + 1]
    const xj = points[j * 2]
    const yj = points[j * 2 + 1]
    area += xi * yj - xj * yi
  }

  return Math.abs(area / 2)
}

// Helper function to calculate polygon centroid
const calculatePolygonCentroid = (points: number[]): { x: number; y: number } => {
  let cx = 0
  let cy = 0
  let area = 0
  const n = points.length / 2

  for (let i = 0; i < n; i++) {
    const j = (i + 1) % n
    const xi = points[i * 2]
    const yi = points[i * 2 + 1]
    const xj = points[j * 2]
    const yj = points[j * 2 + 1]
    const cross = xi * yj - xj * yi
    cx += (xi + xj) * cross
    cy += (yi + yj) * cross
    area += cross
  }

  area /= 2
  cx /= 6 * area
  cy /= 6 * area

  return { x: cx, y: cy }
}

// Helper function to detect closed rooms (polygon shapes)
const closedRooms = computed(() => {
  const rooms: Array<{ points: number[]; area: number; centroid: { x: number; y: number } }> = []

  // Get all wall segments on current level
  const wallSegments = shapes.value
    .filter((shape) => shape.type === 'wall' && shape.points && (shape.level ?? 0) === currentLevel.value)
    .map((shape) => ({
      x1: shape.points![0],
      y1: shape.points![1],
      x2: shape.points![2],
      y2: shape.points![3],
    }))

  if (wallSegments.length === 0) return rooms

  // Build a graph of connected wall segments
  const pointKey = (x: number, y: number) => `${x.toFixed(1)},${y.toFixed(1)}`
  const graph = new Map<string, Array<{ x: number; y: number }>>()

  for (const segment of wallSegments) {
    const key1 = pointKey(segment.x1, segment.y1)
    const key2 = pointKey(segment.x2, segment.y2)

    if (!graph.has(key1)) graph.set(key1, [])
    if (!graph.has(key2)) graph.set(key2, [])

    graph.get(key1)!.push({ x: segment.x2, y: segment.y2 })
    graph.get(key2)!.push({ x: segment.x1, y: segment.y1 })
  }

  // Find closed loops using DFS
  const visited = new Set<string>()
  const findLoop = (
    start: string,
    current: string,
    path: Array<{ x: number; y: number }>,
    visitedInPath: Set<string>
  ): boolean => {
    if (path.length > 2 && current === start) {
      // Found a closed loop
      const points: number[] = []
      for (const point of path) {
        points.push(point.x, point.y)
      }
      const area = calculatePolygonArea(points)
      const centroid = calculatePolygonCentroid(points)
      rooms.push({ points, area, centroid })
      return true
    }

    if (visitedInPath.has(current) && current !== start) {
      return false
    }

    const neighbors = graph.get(current) || []
    visitedInPath.add(current)

    for (const neighbor of neighbors) {
      const neighborKey = pointKey(neighbor.x, neighbor.y)
      if (path.length > 2 && neighborKey === start) {
        // Close the loop
        const points: number[] = []
        for (const point of path) {
          points.push(point.x, point.y)
        }
        const area = calculatePolygonArea(points)
        const centroid = calculatePolygonCentroid(points)
        rooms.push({ points, area, centroid })
        return true
      }

      if (!visitedInPath.has(neighborKey) || (path.length > 2 && neighborKey === start)) {
        path.push(neighbor)
        if (findLoop(start, neighborKey, path, new Set(visitedInPath))) {
          return true
        }
        path.pop()
      }
    }

    return false
  }

  // Try to find loops starting from each point
  for (const [startKey, neighbors] of graph.entries()) {
    if (!visited.has(startKey) && neighbors.length >= 2) {
      const [x, y] = startKey.split(',').map(parseFloat)
      const path = [{ x, y }]
      findLoop(startKey, startKey, path, new Set())
      visited.add(startKey)
    }
  }

  return rooms
})

// Current wall preview line
const currentWallPreview = ref<number[] | null>(null)

// Snap indicator position
const snapIndicator = ref<{ x: number; y: number } | null>(null)

// Alignment guide lines
const alignmentGuides = ref<Array<{ type: 'horizontal' | 'vertical'; position: number }>>([])

// Hover measurements (for showing distances before starting a wall)
const hoverMeasurements = ref<Array<{ x1: number; y1: number; x2: number; y2: number; distance: string }>>([])

const ALIGNMENT_THRESHOLD = 5 // pixels - how close you need to be to show the guide

// Helper function to add a new level
const addNewLevel = () => {
  const newLevelId = levels.value.length
  const levelName = newLevelId === 1 ? 'Első szint' : newLevelId === 2 ? 'Második szint' : `${newLevelId}. szint`
  levels.value.push({ id: newLevelId, name: levelName })
  currentLevel.value = newLevelId
}

// Helper function to find nearest walls and show measurements
const findNearestWallMeasurements = (
  x: number,
  y: number
): Array<{ x1: number; y1: number; x2: number; y2: number; distance: string }> => {
  const measurements: Array<{ x1: number; y1: number; x2: number; y2: number; distance: string; dist: number }> = []

  for (const shape of shapes.value) {
    if (shape.type === 'wall' && shape.points && (shape.level ?? 0) === currentLevel.value) {
      const [x1, y1, x2, y2] = shape.points

      // Calculate perpendicular distance to the line
      const lineLength = Math.sqrt(Math.pow(x2 - x1, 2) + Math.pow(y2 - y1, 2))
      if (lineLength === 0) continue

      const dot = ((x - x1) * (x2 - x1) + (y - y1) * (y2 - y1)) / Math.pow(lineLength, 2)

      // Get the closest point on the wall line
      let closestX, closestY
      if (dot < 0) {
        closestX = x1
        closestY = y1
      } else if (dot > 1) {
        closestX = x2
        closestY = y2
      } else {
        closestX = x1 + dot * (x2 - x1)
        closestY = y1 + dot * (y2 - y1)
      }

      const dist = Math.sqrt(Math.pow(x - closestX, 2) + Math.pow(y - closestY, 2))
      const meters = (dist / PIXELS_PER_METER).toFixed(2)

      measurements.push({
        x1: x,
        y1: y,
        x2: closestX,
        y2: closestY,
        distance: `${meters} m`,
        dist,
      })
    }
  }

  // Sort by distance and return top 3
  return measurements
    .sort((a, b) => a.dist - b.dist)
    .slice(0, 3)
    .map(({ x1, y1, x2, y2, distance }) => ({ x1, y1, x2, y2, distance }))
}

// Helper function to store shape refs
const setShapeRef = (el: { getNode: () => Record<string, (...args: unknown[]) => unknown> } | null, index: number) => {
  if (el) {
    shapeRefs.value.set(index, el)
  }
}

// Watch for selected shape changes to update transformer
watch(
  [selectedShapeIndex, () => shapeRefs.value.size],
  async () => {
    await nextTick()
    if (selectedShapeIndex.value !== null && transformer.value && drawingTool.value === 'select') {
      const shapeNode = shapeRefs.value.get(selectedShapeIndex.value)
      if (shapeNode && shapeNode.getNode) {
        const node = shapeNode.getNode()
        transformer.value.getNode().nodes([node])
        transformer.value.getNode().getLayer().batchDraw()
      }
    } else if (transformer.value) {
      transformer.value.getNode().nodes([])
    }
  },
  { flush: 'post' }
)

// Deselect when changing tools and clear wall points
watch(drawingTool, () => {
  if (drawingTool.value !== 'select') {
    selectedShapeIndex.value = null
  }
  if (drawingTool.value !== 'wall') {
    wallPoints.value = []
    currentWallPreview.value = null
  }
})

// Watch for mode changes and update canvas size
watch(mode, async (newMode) => {
  if (newMode === 'draw') {
    await nextTick()
    // Small delay to ensure DOM is fully rendered
    setTimeout(() => {
      updateCanvasSize()
    }, 100)
  }
})

// Update canvas size based on container
const updateCanvasSize = () => {
  if (canvasContainer.value) {
    const width = canvasContainer.value.clientWidth
    const height = canvasContainer.value.clientHeight
    //console.log('Updating canvas size:', width, height)
    canvasWidth.value = width
    canvasHeight.value = height
  }
}

// Keyboard event listeners and resize observer
onMounted(async () => {
  window.addEventListener('keydown', handleKeyDown)
  window.addEventListener('keyup', handleKeyUp)

  // Wait for DOM to be ready
  await nextTick()

  // Set initial canvas size
  updateCanvasSize()

  // Watch for container size changes
  const resizeObserver = new ResizeObserver(() => {
    updateCanvasSize()
  })

  if (canvasContainer.value) {
    resizeObserver.observe(canvasContainer.value)
  }

  // Store observer for cleanup
  onBeforeUnmount(() => {
    resizeObserver.disconnect()
  })
})

onBeforeUnmount(() => {
  window.removeEventListener('keydown', handleKeyDown)
  window.removeEventListener('keyup', handleKeyUp)
})

const handleKeyDown = (e: KeyboardEvent) => {
  if (e.key === 'Shift') {
    isShiftPressed.value = true
  }
  // Close wall shape with Enter key
  if (e.key === 'Enter' && drawingTool.value === 'wall' && wallPoints.value.length >= 4) {
    e.preventDefault()
    finishWall()
  }
}

const handleKeyUp = (e: KeyboardEvent) => {
  if (e.key === 'Shift') {
    isShiftPressed.value = false
  }
}

// Zoom functions
interface KonvaStageNode {
  scaleX: () => number
  scaleY: () => number
  x: () => number
  y: () => number
  getPointerPosition: () => { x: number; y: number }
}

interface KonvaEventObject {
  evt: WheelEvent & MouseEvent
  target: {
    getStage: () => KonvaStageNode
    [key: string]: unknown
  }
}

const handleWheel = (e: KonvaEventObject) => {
  e.evt.preventDefault()

  const stage = e.target.getStage()
  const oldScale = stage.scaleX()
  const pointer = stage.getPointerPosition()

  // Calculate mouse position relative to stage
  const mousePointTo = {
    x: (pointer.x - stage.x()) / oldScale,
    y: (pointer.y - stage.y()) / oldScale,
  }

  // Zoom in or out
  const scaleBy = 1.1
  const newScale = e.evt.deltaY < 0 ? oldScale * scaleBy : oldScale / scaleBy

  // Limit zoom range
  const clampedScale = Math.max(0.5, Math.min(3, newScale))

  zoom.value = clampedScale

  // Adjust position to keep mouse point in same place
  const newPos = {
    x: pointer.x - mousePointTo.x * clampedScale,
    y: pointer.y - mousePointTo.y * clampedScale,
  }

  stagePosition.value = newPos
}

const resetZoom = () => {
  zoom.value = 1
  stagePosition.value = { x: 0, y: 0 }
}

const zoomIn = () => {
  const newZoom = Math.min(3, zoom.value * 1.2)
  zoom.value = newZoom
}

const zoomOut = () => {
  const newZoom = Math.max(0.5, zoom.value / 1.2)
  zoom.value = newZoom
}

// Methods
const switchMode = (newMode: 'upload' | 'draw') => {
  mode.value = newMode
  if (newMode === 'draw') {
    uploadedImage.value = null
    // Don't emit null - this would clear the existing floor plan data
    // The canvas data will be emitted when shapes change
  } else {
    // When switching to upload mode, clear the shapes
    shapes.value = []
    currentShape.value = null
    selectedShapeIndex.value = null
  }
}

const closeEditor = () => {
  // Emit the current canvas data before closing
  emitCanvasData()
  // Switch back to upload mode (shows the mode selector buttons)
  mode.value = 'upload'
}

const triggerFileInput = () => {
  fileInput.value?.click()
}

const handleFileSelect = (event: Event) => {
  const target = event.target as HTMLInputElement
  if (target.files && target.files[0]) {
    handleFile(target.files[0])
  }
}

const handleDrop = (event: DragEvent) => {
  isDragOver.value = false
  if (event.dataTransfer?.files && event.dataTransfer.files[0]) {
    handleFile(event.dataTransfer.files[0])
  }
}

const handleFile = (file: File) => {
  if (!file.type.startsWith('image/')) {
    alert('Please upload an image file')
    return
  }

  if (file.size > 10 * 1024 * 1024) {
    alert('File size must be less than 10MB')
    return
  }

  const reader = new FileReader()
  reader.onload = (e) => {
    uploadedImage.value = e.target?.result as string
    emit('update:modelValue', file)
    emit('change', file)
  }
  reader.readAsDataURL(file)
}

const clearUploadedImage = () => {
  uploadedImage.value = null
  if (fileInput.value) {
    fileInput.value.value = ''
  }
  emit('update:modelValue', null)
  emit('change', null)
}

// Helper function to get object colors
const getObjectColor = (type: string): string => {
  const colors: Record<string, string> = {
    bed: '#f59e0b', // amber
    table: '#8b4513', // brown
    chair: '#d97706', // darker amber
    sofa: '#fb923c', // orange
    bathtub: '#3b82f6', // blue
    toilet: '#60a5fa', // lighter blue
    sink: '#93c5fd', // even lighter blue
    stove: '#ef4444', // red
  }
  return colors[type] || '#94a3b8'
}

// Helper function to get default object size
const getObjectSize = (type: string): { width: number; height: number } => {
  const sizes: Record<string, { width: number; height: number }> = {
    bed: { width: 80, height: 120 },
    table: { width: 80, height: 80 },
    chair: { width: 40, height: 40 },
    sofa: { width: 100, height: 60 },
    bathtub: { width: 70, height: 140 },
    toilet: { width: 40, height: 60 },
    sink: { width: 50, height: 40 },
    stove: { width: 60, height: 60 },
  }
  return sizes[type] || { width: 60, height: 60 }
}

// Object selection method
const selectObject = (objectType: string) => {
  drawingTool.value = objectType as typeof drawingTool.value
  showObjectsMenu.value = false
}

// Level selection method
const selectLevel = (levelId: number) => {
  currentLevel.value = levelId
  showLevelsMenu.value = false
}

// Text methods
const openTextInput = (x: number, y: number) => {
  textInputPosition.value = { x, y }
  textInputValue.value = ''
  showTextInput.value = true
}

const closeTextInput = () => {
  showTextInput.value = false
  textInputValue.value = ''
}

const submitText = () => {
  if (textInputValue.value.trim()) {
    shapes.value.push({
      type: 'text',
      x: textInputPosition.value.x,
      y: textInputPosition.value.y,
      text: textInputValue.value.trim(),
      fontSize: 16,
      level: currentLevel.value,
    })
    emitCanvasData()
  }
  closeTextInput()
}

const editText = (index: number) => {
  const shape = shapes.value[index]
  if (shape.type === 'text') {
    textInputValue.value = shape.text || ''
    textInputPosition.value = { x: shape.x!, y: shape.y! }
    showTextInput.value = true
    // Remove the old text shape - it will be replaced when submitted
    shapes.value.splice(index, 1)
    selectedShapeIndex.value = null
  }
}

// Helper function to snap to wall endpoints AND wall lines when drawing walls
const snapToWallEndpoint = (x: number, y: number): { x: number; y: number } | null => {
  let closestSnap: { x: number; y: number; dist: number } | null = null

  // Check if we're close to the first point (to close the room)
  if (wallPoints.value.length >= 4) {
    const firstX = wallPoints.value[0]
    const firstY = wallPoints.value[1]
    const dist = Math.sqrt(Math.pow(x - firstX, 2) + Math.pow(y - firstY, 2))

    if (dist < ENDPOINT_SNAP_THRESHOLD) {
      closestSnap = { x: firstX, y: firstY, dist }
    }
  }

  // Check if we're close to any existing wall endpoints OR wall lines (only on current level)
  for (const shape of shapes.value) {
    if (shape.type === 'wall' && shape.points && (shape.level ?? 0) === currentLevel.value) {
      const [x1, y1, x2, y2] = shape.points

      // Check endpoints first (they have priority)
      const distToStart = Math.sqrt(Math.pow(x - x1, 2) + Math.pow(y - y1, 2))
      const distToEnd = Math.sqrt(Math.pow(x - x2, 2) + Math.pow(y - y2, 2))

      // Debug logging
      //console.log(`Checking wall endpoint: (${x1}, ${y1}) - Distance: ${distToStart.toFixed(2)}px, Threshold: ${ENDPOINT_SNAP_THRESHOLD}px`)
      //console.log(`Checking wall endpoint: (${x2}, ${y2}) - Distance: ${distToEnd.toFixed(2)}px, Threshold: ${ENDPOINT_SNAP_THRESHOLD}px`)

      if (distToStart < ENDPOINT_SNAP_THRESHOLD && (!closestSnap || distToStart < closestSnap.dist)) {
        //console.log(`✅ SNAPPING to endpoint (${x1}, ${y1})`)
        closestSnap = { x: x1, y: y1, dist: distToStart }
      }
      if (distToEnd < ENDPOINT_SNAP_THRESHOLD && (!closestSnap || distToEnd < closestSnap.dist)) {
        //console.log(`✅ SNAPPING to endpoint (${x2}, ${y2})`)
        closestSnap = { x: x2, y: y2, dist: distToEnd }
      }

      // Check if we're close to the wall line itself
      const lineLength = Math.sqrt(Math.pow(x2 - x1, 2) + Math.pow(y2 - y1, 2))
      if (lineLength > 0) {
        // Calculate projection onto the line
        const dot = ((x - x1) * (x2 - x1) + (y - y1) * (y2 - y1)) / Math.pow(lineLength, 2)

        // Only snap if the projection is on the line segment (not extended)
        if (dot >= 0 && dot <= 1) {
          const projX = x1 + dot * (x2 - x1)
          const projY = y1 + dot * (y2 - y1)
          const distToLine = Math.sqrt(Math.pow(x - projX, 2) + Math.pow(y - projY, 2))

          // Snap to wall line if close enough - endpoints already checked above with priority
          if (distToLine < SNAP_THRESHOLD && (!closestSnap || distToLine < closestSnap.dist)) {
            closestSnap = { x: projX, y: projY, dist: distToLine }
          }
        }
      }
    }
  }

  return closestSnap ? { x: closestSnap.x, y: closestSnap.y } : null
}

// Helper function to constrain angle to 0, 90, 180, 270 degrees
const constrainToCardinalDirection = (
  startX: number,
  startY: number,
  endX: number,
  endY: number
): { x: number; y: number } => {
  const dx = endX - startX
  const dy = endY - startY

  // Determine which direction is stronger
  if (Math.abs(dx) > Math.abs(dy)) {
    // Horizontal line (0 or 180 degrees)
    return { x: endX, y: startY }
  } else {
    // Vertical line (90 or 270 degrees)
    return { x: startX, y: endY }
  }
}

// Helper function to find alignment guides when drawing
const findAlignmentGuides = (x: number, y: number): Array<{ type: 'horizontal' | 'vertical'; position: number }> => {
  const guides: Array<{ type: 'horizontal' | 'vertical'; position: number }> = []
  const checkedPositions = new Set<string>()

  // Collect all wall endpoints (including current wall points and existing walls)
  const allEndpoints: Array<{ x: number; y: number }> = []

  // Add existing wall endpoint coordinates (only on current level)
  for (const shape of shapes.value) {
    if (shape.type === 'wall' && shape.points && (shape.level ?? 0) === currentLevel.value) {
      const [x1, y1, x2, y2] = shape.points
      allEndpoints.push({ x: x1, y: y1 })
      allEndpoints.push({ x: x2, y: y2 })
    }
  }

  // Add already placed wall points
  for (let i = 0; i < wallPoints.value.length; i += 2) {
    allEndpoints.push({
      x: wallPoints.value[i],
      y: wallPoints.value[i + 1],
    })
  }

  // Check for horizontal alignment (same Y coordinate)
  for (const endpoint of allEndpoints) {
    const key = `h-${endpoint.y}`
    if (!checkedPositions.has(key) && Math.abs(y - endpoint.y) <= ALIGNMENT_THRESHOLD) {
      guides.push({ type: 'horizontal', position: endpoint.y })
      checkedPositions.add(key)
    }
  }

  // Check for vertical alignment (same X coordinate)
  for (const endpoint of allEndpoints) {
    const key = `v-${endpoint.x}`
    if (!checkedPositions.has(key) && Math.abs(x - endpoint.x) <= ALIGNMENT_THRESHOLD) {
      guides.push({ type: 'vertical', position: endpoint.x })
      checkedPositions.add(key)
    }
  }

  return guides
}

// Helper function to find nearby walls (only on current level)
const findNearbyWalls = (x: number, y: number): { x: number; y: number } | null => {
  for (const shape of shapes.value) {
    if (shape.type === 'wall' && shape.points && (shape.level ?? 0) === currentLevel.value) {
      const [x1, y1, x2, y2] = shape.points

      // Check distance to line segment
      const distToStart = Math.sqrt(Math.pow(x - x1, 2) + Math.pow(y - y1, 2))
      const distToEnd = Math.sqrt(Math.pow(x - x2, 2) + Math.pow(y - y2, 2))

      if (distToStart < SNAP_THRESHOLD) {
        return { x: x1, y: y1 }
      }
      if (distToEnd < SNAP_THRESHOLD) {
        return { x: x2, y: y2 }
      }

      // Check distance to line
      const lineLength = Math.sqrt(Math.pow(x2 - x1, 2) + Math.pow(y2 - y1, 2))
      if (lineLength === 0) continue

      const dot = ((x - x1) * (x2 - x1) + (y - y1) * (y2 - y1)) / Math.pow(lineLength, 2)

      if (dot >= 0 && dot <= 1) {
        const projX = x1 + dot * (x2 - x1)
        const projY = y1 + dot * (y2 - y1)
        const distToLine = Math.sqrt(Math.pow(x - projX, 2) + Math.pow(y - projY, 2))

        if (distToLine < SNAP_THRESHOLD) {
          return { x: projX, y: projY }
        }
      }
    }
  }
  return null
}

// Helper function to find nearby object edges (not used for room anymore, but kept for potential future use)
const _findNearbyObjectEdge = (_x: number, _y: number): { x: number; y: number } | null => {
  // Not currently used, but can be enabled if needed for snapping to objects
  return null
}

const snapToWalls = (x: number, y: number): { x: number; y: number } => {
  // Try to snap to walls first
  const wallSnap = findNearbyWalls(x, y)
  if (wallSnap) return wallSnap

  return { x, y }
}

// Helper function to find the wall and its angle at a given position
const findWallAtPosition = (
  x: number,
  y: number
): { x: number; y: number; angle: number; wallPoints: number[] } | null => {
  for (const shape of shapes.value) {
    if (shape.type === 'wall' && shape.points && (shape.level ?? 0) === currentLevel.value) {
      const [x1, y1, x2, y2] = shape.points

      // Check distance to line segment
      const lineLength = Math.sqrt(Math.pow(x2 - x1, 2) + Math.pow(y2 - y1, 2))
      if (lineLength === 0) continue

      const dot = ((x - x1) * (x2 - x1) + (y - y1) * (y2 - y1)) / Math.pow(lineLength, 2)

      if (dot >= 0 && dot <= 1) {
        const projX = x1 + dot * (x2 - x1)
        const projY = y1 + dot * (y2 - y1)
        const distToLine = Math.sqrt(Math.pow(x - projX, 2) + Math.pow(y - projY, 2))

        if (distToLine < SNAP_THRESHOLD) {
          // Calculate angle of the wall
          const angle = (Math.atan2(y2 - y1, x2 - x1) * 180) / Math.PI
          return { x: projX, y: projY, angle, wallPoints: shape.points }
        }
      }
    }
  }
  return null
}

// Selection methods
const selectShape = (index: number) => {
  if (drawingTool.value === 'select') {
    selectedShapeIndex.value = index
  }
}

const deleteSelectedShape = () => {
  if (selectedShapeIndex.value !== null) {
    shapes.value.splice(selectedShapeIndex.value, 1)
    shapeRefs.value.delete(selectedShapeIndex.value)
    selectedShapeIndex.value = null
    emitCanvasData()
  }
}

// Helper function to check if a point is on a wall segment
const isPointOnWallSegment = (px: number, py: number, x1: number, y1: number, x2: number, y2: number): boolean => {
  const threshold = 10 // Threshold for considering a point "on" the wall

  // Calculate the distance from point to line segment
  const lineLength = Math.sqrt(Math.pow(x2 - x1, 2) + Math.pow(y2 - y1, 2))
  if (lineLength === 0) return false

  const dot = ((px - x1) * (x2 - x1) + (py - y1) * (y2 - y1)) / Math.pow(lineLength, 2)

  // Check if projection is on the segment (not extended)
  if (dot < 0 || dot > 1) return false

  // Calculate perpendicular distance to line
  const projX = x1 + dot * (x2 - x1)
  const projY = y1 + dot * (y2 - y1)
  const dist = Math.sqrt(Math.pow(px - projX, 2) + Math.pow(py - projY, 2))

  return dist < threshold
}

// Helper function to find all walls connected to a specific point
const findConnectedWalls = (
  x: number,
  y: number,
  excludeIndex?: number
): Array<{ index: number; endpointIndex: number }> => {
  const connected: Array<{ index: number; endpointIndex: number }> = []
  const threshold = 2 // Very small threshold for exact connection detection

  shapes.value.forEach((shape, index) => {
    if (index === excludeIndex) return
    if (shape.type !== 'wall' || !shape.points) return
    if ((shape.level ?? 0) !== currentLevel.value) return

    const [x1, y1, x2, y2] = shape.points

    // Check if start point matches
    const distToStart = Math.sqrt(Math.pow(x - x1, 2) + Math.pow(y - y1, 2))
    if (distToStart < threshold) {
      connected.push({ index, endpointIndex: 0 })
    }

    // Check if end point matches
    const distToEnd = Math.sqrt(Math.pow(x - x2, 2) + Math.pow(y - y2, 2))
    if (distToEnd < threshold) {
      connected.push({ index, endpointIndex: 2 })
    }
  })

  return connected
}

// Helper function to check if a wall has any connections
const isWallConnected = (wallIndex: number): boolean => {
  const wall = shapes.value[wallIndex]
  if (!wall || wall.type !== 'wall' || !wall.points) return false

  const [x1, y1, x2, y2] = wall.points
  const startConnected = findConnectedWalls(x1, y1, wallIndex)
  const endConnected = findConnectedWalls(x2, y2, wallIndex)

  return startConnected.length > 0 || endConnected.length > 0
}

// Handle wall endpoint dragging
const handleWallEndpointDrag = (e: KonvaEventObject, wallIndex: number, endpointIndex: number) => {
  const circle = e.target as unknown as { x: (v?: number) => number; y: (v?: number) => number }
  let newX = circle.x()
  let newY = circle.y()

  const wall = shapes.value[wallIndex]
  if (!wall.points) return

  // Get the old position before updating
  const oldX = wall.points[endpointIndex]
  const oldY = wall.points[endpointIndex + 1]

  // Get the other endpoint (the one not being dragged)
  const otherEndpointIndex = endpointIndex === 0 ? 2 : 0
  const otherX = wall.points[otherEndpointIndex]
  const otherY = wall.points[otherEndpointIndex + 1]

  // Apply shift constraint if Shift key is pressed
  if (isShiftPressed.value) {
    const dx = Math.abs(newX - otherX)
    const dy = Math.abs(newY - otherY)

    // Lock to the axis with more movement
    if (dx > dy) {
      // Horizontal movement - lock Y to other endpoint's Y
      newY = otherY
    } else {
      // Vertical movement - lock X to other endpoint's X
      newX = otherX
    }
  }

  // Update the circle position to the constrained position
  circle.x(newX)
  circle.y(newY)

  // Update the dragged wall's endpoint
  wall.points[endpointIndex] = newX
  wall.points[endpointIndex + 1] = newY

  // Find and update all connected walls
  const connectedWalls = findConnectedWalls(oldX, oldY, wallIndex)

  connectedWalls.forEach(({ index, endpointIndex: connectedEndpoint }) => {
    const connectedWall = shapes.value[index]
    if (connectedWall.points) {
      connectedWall.points[connectedEndpoint] = newX
      connectedWall.points[connectedEndpoint + 1] = newY
    }
  })
}

// Store original positions before dragging
const wallDragData = ref<{
  wallOriginalPoints?: number[]
  connectedWallsOriginalPoints?: Map<number, number[]>
  doorsAndWindows?: Array<{ index: number; originalPoints: number[] }>
}>({})

const handleWallDragStart = (_e: KonvaEventObject, index: number) => {
  const shape = shapes.value[index]
  if (shape.type === 'wall' && shape.points) {
    // Store original position of the dragged wall
    wallDragData.value.wallOriginalPoints = [...shape.points]

    // Store original positions of all connected walls
    wallDragData.value.connectedWallsOriginalPoints = new Map()
    const startConnected = findConnectedWalls(shape.points[0], shape.points[1], index)
    const endConnected = findConnectedWalls(shape.points[2], shape.points[3], index)

    ;[...startConnected, ...endConnected].forEach(({ index: connectedIndex }) => {
      const connectedWall = shapes.value[connectedIndex]
      if (connectedWall.points && !wallDragData.value.connectedWallsOriginalPoints!.has(connectedIndex)) {
        wallDragData.value.connectedWallsOriginalPoints!.set(connectedIndex, [...connectedWall.points])
      }
    })

    // Store original positions of doors and windows on this wall
    const doorsAndWindows: Array<{ index: number; originalPoints: number[] }> = []
    shapes.value.forEach((s, i) => {
      if (i === index) return
      if ((s.type === 'door' || s.type === 'window') && s.points && (s.level ?? 0) === currentLevel.value) {
        if (
          isPointOnWallSegment(
            s.points[0],
            s.points[1],
            shape.points[0],
            shape.points[1],
            shape.points[2],
            shape.points[3]
          )
        ) {
          doorsAndWindows.push({
            index: i,
            originalPoints: [...s.points],
          })
        }
      }
    })
    wallDragData.value.doorsAndWindows = doorsAndWindows
  }
}

const handleWallDragMove = (e: KonvaEventObject, index: number) => {
  const node = e.target as unknown as { points: () => number[]; getLayer: () => { batchDraw: () => void } | null }
  const shape = shapes.value[index]

  if (shape.type === 'wall' && wallDragData.value.wallOriginalPoints) {
    const oldPoints = wallDragData.value.wallOriginalPoints
    const newPoints = node.points()

    // Calculate delta movement from the original start position
    const deltaX = newPoints[0] - oldPoints[0]
    const deltaY = newPoints[1] - oldPoints[1]

    // Update the wall position
    shape.points = newPoints

    // Update connected walls at both endpoints - they should stretch, not move
    const startConnected = findConnectedWalls(oldPoints[0], oldPoints[1], index)
    const endConnected = findConnectedWalls(oldPoints[2], oldPoints[3], index)

    // Update walls connected to start point - only move the endpoint that touches this wall
    startConnected.forEach(({ index: connectedIndex, endpointIndex }) => {
      const connectedWall = shapes.value[connectedIndex]
      if (connectedWall.points) {
        // Only update the specific endpoint that was connected
        connectedWall.points[endpointIndex] = newPoints[0]
        connectedWall.points[endpointIndex + 1] = newPoints[1]

        // Force update the Konva node
        const connectedNode = shapeRefs.value.get(connectedIndex)
        if (connectedNode && connectedNode.getNode) {
          connectedNode.getNode().points(connectedWall.points)
          // Force redraw
          connectedNode.getNode().getLayer()?.batchDraw()
        }
      }
    })

    // Update walls connected to end point - only move the endpoint that touches this wall
    endConnected.forEach(({ index: connectedIndex, endpointIndex }) => {
      const connectedWall = shapes.value[connectedIndex]
      if (connectedWall.points) {
        // Only update the specific endpoint that was connected
        connectedWall.points[endpointIndex] = newPoints[2]
        connectedWall.points[endpointIndex + 1] = newPoints[3]

        // Force update the Konva node
        const connectedNode = shapeRefs.value.get(connectedIndex)
        if (connectedNode && connectedNode.getNode) {
          connectedNode.getNode().points(connectedWall.points)
          // Force redraw
          connectedNode.getNode().getLayer()?.batchDraw()
        }
      }
    })

    // Move doors and windows that are on this wall
    const doorsAndWindows = wallDragData.value.doorsAndWindows || []
    doorsAndWindows.forEach((item) => {
      const s = shapes.value[item.index]
      if (s && s.points) {
        s.points[0] = item.originalPoints[0] + deltaX
        s.points[1] = item.originalPoints[1] + deltaY
        s.points[2] = item.originalPoints[2] + deltaX
        s.points[3] = item.originalPoints[3] + deltaY

        // Force update the Konva node for door/window
        const doorWindowNode = shapeRefs.value.get(item.index)
        if (doorWindowNode && doorWindowNode.getNode) {
          doorWindowNode.getNode().points(s.points)
          // Force redraw
          doorWindowNode.getNode().getLayer()?.batchDraw()
        }
      }
    })

    // Force redraw the layer
    node.getLayer()?.batchDraw()
  }
}

const handleShapeDragEnd = (e: KonvaEventObject, index: number) => {
  const node = e.target as unknown as {
    points: () => number[]
    x: () => number
    y: () => number
    width: () => number
    height: () => number
    scaleX: (v?: number) => number
    scaleY: (v?: number) => number
    rotation: () => number
  }
  const shape = shapes.value[index]

  if (shape.type === 'wall') {
    // Cleanup drag data
    wallDragData.value = {}
  } else if (shape.type === 'door' || shape.type === 'window') {
    // Update line position for door and window
    shape.points = node.points()
  } else if (['bed', 'table', 'chair', 'bathtub', 'toilet', 'sink', 'stove', 'sofa'].includes(shape.type)) {
    // Update rect position for objects
    shape.x = node.x()
    shape.y = node.y()
    shape.width = node.width() * node.scaleX()
    shape.height = node.height() * node.scaleY()
    shape.rotation = node.rotation()

    // Reset scale after applying it to dimensions
    node.scaleX(1)
    node.scaleY(1)
  } else if (shape.type === 'text') {
    // Update text position
    shape.x = node.x()
    shape.y = node.y()
    shape.rotation = node.rotation()
  }

  emitCanvasData()
}

// Helper function to split walls when a new wall connects to their middle
const splitWallsAtPoint = (x: number, y: number) => {
  const threshold = 5 // Detection threshold for point on wall
  const wallsToSplit: Array<{ index: number; splitPoint: { x: number; y: number } }> = []

  // Find all walls that need to be split
  shapes.value.forEach((shape, index) => {
    if (shape.type !== 'wall' || !shape.points) return
    if ((shape.level ?? 0) !== currentLevel.value) return

    const [x1, y1, x2, y2] = shape.points

    // Check if the point is at an endpoint (don't split at endpoints)
    const distToStart = Math.sqrt(Math.pow(x - x1, 2) + Math.pow(y - y1, 2))
    const distToEnd = Math.sqrt(Math.pow(x - x2, 2) + Math.pow(y - y2, 2))

    if (distToStart < 2 || distToEnd < 2) {
      // Point is at an endpoint, don't split
      return
    }

    // Check if point is on the wall segment
    const lineLength = Math.sqrt(Math.pow(x2 - x1, 2) + Math.pow(y2 - y1, 2))
    if (lineLength === 0) return

    const dot = ((x - x1) * (x2 - x1) + (y - y1) * (y2 - y1)) / Math.pow(lineLength, 2)

    // Only split if the point is actually on the segment (not extended)
    if (dot <= 0 || dot >= 1) return

    // Calculate perpendicular distance to line
    const projX = x1 + dot * (x2 - x1)
    const projY = y1 + dot * (y2 - y1)
    const dist = Math.sqrt(Math.pow(x - projX, 2) + Math.pow(y - projY, 2))

    if (dist < threshold) {
      wallsToSplit.push({
        index,
        splitPoint: { x: projX, y: projY },
      })
    }
  })

  // Split the walls (iterate backwards to preserve indices)
  wallsToSplit.reverse().forEach(({ index, splitPoint }) => {
    const wall = shapes.value[index]
    const [x1, y1, x2, y2] = wall.points!

    // Create two new wall segments
    const wall1 = {
      type: 'wall' as const,
      points: [x1, y1, splitPoint.x, splitPoint.y],
      level: wall.level ?? currentLevel.value,
    }

    const wall2 = {
      type: 'wall' as const,
      points: [splitPoint.x, splitPoint.y, x2, y2],
      level: wall.level ?? currentLevel.value,
    }

    // Replace the original wall with the two new segments
    shapes.value.splice(index, 1, wall1, wall2)
  })
}

// Wall drawing methods
const finishWall = () => {
  if (wallPoints.value.length >= 4) {
    // Before creating walls, check if any endpoints need to split existing walls
    for (let i = 0; i < wallPoints.value.length; i += 2) {
      const x = wallPoints.value[i]
      const y = wallPoints.value[i + 1]
      splitWallsAtPoint(x, y)
    }

    // Create wall segments from points
    for (let i = 0; i < wallPoints.value.length - 2; i += 2) {
      shapes.value.push({
        type: 'wall',
        points: [wallPoints.value[i], wallPoints.value[i + 1], wallPoints.value[i + 2], wallPoints.value[i + 3]],
        level: currentLevel.value,
      })
    }
    wallPoints.value = []
    currentWallPreview.value = null
    emitCanvasData()
  }
}

const cancelWall = () => {
  wallPoints.value = []
  currentWallPreview.value = null
}

// Drawing methods
const handleStageMouseDown = (e: KonvaEventObject) => {
  // If clicking on stage background, deselect
  if (e.target === e.target.getStage()) {
    // Get pointer position adjusted for zoom and pan
    const stage = e.target.getStage()
    const pointerPos = stage.getPointerPosition()
    const pos = {
      x: (pointerPos.x - stage.x()) / stage.scaleX(),
      y: (pointerPos.y - stage.y()) / stage.scaleY(),
    }
    selectedShapeIndex.value = null

    // If drawing wall with points, add a new point
    if (drawingTool.value === 'wall') {
      let finalX = pos.x
      let finalY = pos.y

      // Apply snapping and constraints
      if (wallPoints.value.length >= 2) {
        const lastX = wallPoints.value[wallPoints.value.length - 2]
        const lastY = wallPoints.value[wallPoints.value.length - 1]

        // Check endpoint snapping first (to close room or connect to existing walls)
        const endpointSnap = snapToWallEndpoint(finalX, finalY)
        if (endpointSnap) {
          finalX = endpointSnap.x
          finalY = endpointSnap.y
        } else if (isShiftPressed.value) {
          // Apply angle constraint if Shift is pressed
          const constrained = constrainToCardinalDirection(lastX, lastY, finalX, finalY)
          finalX = constrained.x
          finalY = constrained.y
        }
      } else {
        // For the first point, also check if we're near an existing wall endpoint
        const endpointSnap = snapToWallEndpoint(finalX, finalY)
        if (endpointSnap) {
          finalX = endpointSnap.x
          finalY = endpointSnap.y
        }
      }

      wallPoints.value.push(finalX, finalY)
      return
    }

    // If text tool, open text input
    if (drawingTool.value === 'text') {
      openTextInput(pos.x, pos.y)
      return
    }

    // If object tool, create object with default size
    if (['bed', 'table', 'chair', 'bathtub', 'toilet', 'sink', 'stove', 'sofa'].includes(drawingTool.value)) {
      const size = getObjectSize(drawingTool.value)
      shapes.value.push({
        type: drawingTool.value as Shape['type'],
        x: pos.x,
        y: pos.y,
        width: size.width,
        height: size.height,
        rotation: 0,
        level: currentLevel.value,
      })
      emitCanvasData()
      return
    }

    return
  }

  // If in select mode, don't draw
  if (drawingTool.value === 'select') return

  // For wall tool, clicking on canvas already handles it above
  if (drawingTool.value === 'wall') return

  // For text and objects, handled above
  if (
    drawingTool.value === 'text' ||
    ['bed', 'table', 'chair', 'bathtub', 'toilet', 'sink', 'stove', 'sofa'].includes(drawingTool.value)
  )
    return

  isDrawing.value = true
  // Get pointer position adjusted for zoom and pan
  const stage = e.target.getStage()
  const pointerPos = stage.getPointerPosition()
  const pos = {
    x: (pointerPos.x - stage.x()) / stage.scaleX(),
    y: (pointerPos.y - stage.y()) / stage.scaleY(),
  }

  // Apply snapping for doors and windows
  if (drawingTool.value === 'door') {
    const snappedPos = snapToWalls(pos.x, pos.y)
    currentShape.value = {
      type: drawingTool.value,
      points: [snappedPos.x, snappedPos.y, snappedPos.x, snappedPos.y],
      level: currentLevel.value,
    }
  } else if (drawingTool.value === 'window') {
    // Find the wall and its angle
    const wallInfo = findWallAtPosition(pos.x, pos.y)
    if (wallInfo) {
      currentShape.value = {
        type: drawingTool.value,
        points: [wallInfo.x, wallInfo.y, wallInfo.x, wallInfo.y],
        wallAngle: wallInfo.angle,
        level: currentLevel.value,
      }
    } else {
      // Fallback if not on a wall
      currentShape.value = {
        type: drawingTool.value,
        points: [pos.x, pos.y, pos.x, pos.y],
        wallAngle: 0,
        level: currentLevel.value,
      }
    }
  }
}

const handleMouseMove = (e: KonvaEventObject) => {
  // Get pointer position adjusted for zoom and pan
  const stage = e.target.getStage()
  const pointerPos = stage.getPointerPosition()
  const pos = {
    x: (pointerPos.x - stage.x()) / stage.scaleX(),
    y: (pointerPos.y - stage.y()) / stage.scaleY(),
  }

  // Update wall preview if drawing walls
  if (drawingTool.value === 'wall') {
    if (wallPoints.value.length >= 2) {
      // If we have at least one point placed, show preview line
      const lastX = wallPoints.value[wallPoints.value.length - 2]
      const lastY = wallPoints.value[wallPoints.value.length - 1]

      let previewX = pos.x
      let previewY = pos.y

      // Apply endpoint snapping first (highest priority)
      const endpointSnap = snapToWallEndpoint(previewX, previewY)
      if (endpointSnap) {
        previewX = endpointSnap.x
        previewY = endpointSnap.y
        // Show snap indicator
        snapIndicator.value = { x: previewX, y: previewY }
        // Clear alignment guides when snapping to endpoint
        alignmentGuides.value = []
      } else {
        snapIndicator.value = null
        if (isShiftPressed.value) {
          // Apply angle constraint if Shift is pressed
          const constrained = constrainToCardinalDirection(lastX, lastY, previewX, previewY)
          previewX = constrained.x
          previewY = constrained.y
        }

        // Find and show alignment guides (only when not snapping to endpoints)
        alignmentGuides.value = findAlignmentGuides(previewX, previewY)
      }

      currentWallPreview.value = [lastX, lastY, previewX, previewY]
    } else if (wallPoints.value.length === 0) {
      // For the first point, show snap indicator if hovering near existing wall endpoints
      const endpointSnap = snapToWallEndpoint(pos.x, pos.y)
      if (endpointSnap) {
        snapIndicator.value = { x: endpointSnap.x, y: endpointSnap.y }
      } else {
        snapIndicator.value = null
      }
      alignmentGuides.value = []

      // Show distance measurements to nearest walls when hovering before starting
      hoverMeasurements.value = findNearestWallMeasurements(pos.x, pos.y)
    }
  } else if (drawingTool.value === 'door' || drawingTool.value === 'window') {
    // Show distance measurements to nearest walls only when hovering (before starting to draw)
    if (!isDrawing.value) {
      // Before starting to draw, show measurements from cursor position
      hoverMeasurements.value = findNearestWallMeasurements(pos.x, pos.y)
    } else {
      // Clear measurements once we start drawing (setting the width/height)
      hoverMeasurements.value = []
    }
    snapIndicator.value = null
    alignmentGuides.value = []
  } else {
    // Clear snap indicator and guides when not drawing walls, doors, or windows
    snapIndicator.value = null
    alignmentGuides.value = []
    hoverMeasurements.value = []
  }

  // Handle other tools
  if (!isDrawing.value || !currentShape.value) return

  if (drawingTool.value === 'door') {
    const snappedPos = snapToWalls(pos.x, pos.y)
    currentShape.value.points = [
      currentShape.value.points![0],
      currentShape.value.points![1],
      snappedPos.x,
      snappedPos.y,
    ]
  } else if (drawingTool.value === 'window') {
    // Find the wall and snap the end point along the wall
    const wallInfo = findWallAtPosition(pos.x, pos.y)
    if (wallInfo && currentShape.value.points) {
      // Calculate distance along the wall from the start point
      const startX = currentShape.value.points[0]
      const startY = currentShape.value.points[1]
      const dx = wallInfo.x - startX
      const dy = wallInfo.y - startY
      const distance = Math.sqrt(dx * dx + dy * dy)

      // Get the wall angle from the current shape
      const angle = currentShape.value.wallAngle || 0
      const radians = (angle * Math.PI) / 180

      // Calculate end point along the wall direction
      const endX = startX + distance * Math.cos(radians)
      const endY = startY + distance * Math.sin(radians)

      currentShape.value.points = [startX, startY, endX, endY]
    }
  }
}

const handleMouseUp = () => {
  if (isDrawing.value && currentShape.value) {
    shapes.value.push({ ...currentShape.value })
    emitCanvasData()
  }
  isDrawing.value = false
  currentShape.value = null
}

const clearCanvas = () => {
  shapes.value = []
  shapeRefs.value.clear()
  selectedShapeIndex.value = null
  wallPoints.value = []
  currentWallPreview.value = null
  emitCanvasData()
}

const undoLastAction = () => {
  if (shapes.value.length > 0) {
    const lastIndex = shapes.value.length - 1
    shapes.value.pop()
    shapeRefs.value.delete(lastIndex)
    if (selectedShapeIndex.value === lastIndex) {
      selectedShapeIndex.value = null
    }
    emitCanvasData()
  }
}

const emitCanvasData = () => {
  if (mode.value === 'upload') {
    // Upload mode - emit uploaded image
    return
  }

  // Export canvas as proper floor plan data structure
  const floorPlanData = {
    mode: 'draw',
    levels: levels.value.map((level) => ({
      id: level.id,
      name: level.name,
      shapes: shapes.value
        .filter((shape) => shape.level === level.id)
        .map((shape) => ({
          ...shape,
          level: shape.level || currentLevel.value,
        })),
    })),
    zoom: zoom.value,
    pan: {
      x: pan.value.x,
      y: pan.value.y,
    },
    created_at: new Date().toISOString(),
    updated_at: new Date().toISOString(),
  }

  emit('update:modelValue', floorPlanData)
  emit('change', floorPlanData)
}

const _getInstructions = () => {
  switch (drawingTool.value) {
    case 'select':
      return t('properties.floor_plan.instructions.select_mode')
    case 'wall':
      if (wallPoints.value.length === 0) {
        return t('properties.floor_plan.instructions.wall_start')
      } else if (wallPoints.value.length === 2) {
        return t('properties.floor_plan.instructions.wall_second_point')
      } else {
        return t('properties.floor_plan.instructions.wall_continue', { count: wallPoints.value.length / 2 })
      }
    case 'door':
      return t('properties.floor_plan.instructions.door_mode')
    case 'window':
      return t('properties.floor_plan.instructions.window_mode')
    case 'text':
      return t('properties.floor_plan.instructions.text_mode')
    case 'bed':
    case 'table':
    case 'chair':
    case 'sofa':
    case 'bathtub':
    case 'toilet':
    case 'sink':
    case 'stove':
      return t('properties.floor_plan.instructions.object_mode', {
        object: t(`properties.floor_plan.tools.${drawingTool.value}`),
      })
    default:
      return t('properties.floor_plan.instructions.select_mode')
  }
}

// Floor plan data structure from backend
interface FloorPlanModelData {
  mode: string
  levels?: Array<{ id: number; name: string; shapes?: Shape[] }>
  zoom?: number
  pan?: { x: number; y: number }
  image_url?: string
}

// Initialize from modelValue if provided
if (props.modelValue) {
  if (typeof props.modelValue === 'object' && props.modelValue !== null) {
    const data = props.modelValue as unknown as FloorPlanModelData
    if (data.mode === 'draw' && data.levels) {
      // Load draw mode data (but don't auto-open the editor)
      // mode.value = 'draw' // REMOVED - don't auto-open on init
      levels.value = data.levels.map((level) => ({
        id: level.id,
        name: level.name,
      }))

      // Flatten all shapes from all levels
      const allShapes: Shape[] = []
      data.levels.forEach((level) => {
        if (level.shapes && Array.isArray(level.shapes)) {
          allShapes.push(...level.shapes)
        }
      })
      shapes.value = allShapes

      if (data.levels.length > 0) {
        currentLevel.value = data.levels[0].id
      }

      if (data.zoom) zoom.value = data.zoom
      if (data.pan) {
        pan.value.x = data.pan.x || 0
        pan.value.y = data.pan.y || 0
      }
    } else if (data.mode === 'upload' && data.image_url) {
      // Load upload mode data
      mode.value = 'upload'
      uploadedImage.value = data.image_url
    }
  } else if (typeof props.modelValue === 'string') {
    // Backward compatibility with old string format
    try {
      const parsed = JSON.parse(props.modelValue)
      if (Array.isArray(parsed)) {
        shapes.value = parsed
        mode.value = 'draw'
      } else {
        uploadedImage.value = props.modelValue
        mode.value = 'upload'
      }
    } catch {
      uploadedImage.value = props.modelValue
      mode.value = 'upload'
    }
  }
}

// Watch for changes to modelValue (when data loads from backend)
watch(
  () => props.modelValue,
  (newValue) => {
    if (!newValue) {
      return
    }

    if (typeof newValue === 'object' && newValue !== null) {
      const data = newValue as FloorPlanModelData
      if (data.mode === 'draw' && data.levels) {
        // Don't auto-open the editor, just load the data
        // mode.value = 'draw' // REMOVED - don't auto-open
        levels.value = data.levels.map((level) => ({
          id: level.id,
          name: level.name,
        }))

        // Flatten all shapes from all levels
        const allShapes: Shape[] = []
        data.levels.forEach((level) => {
          if (level.shapes && Array.isArray(level.shapes)) {
            allShapes.push(...level.shapes)
          }
        })
        shapes.value = allShapes

        if (data.levels.length > 0) {
          currentLevel.value = data.levels[0].id
        }

        if (data.zoom) zoom.value = data.zoom
        if (data.pan) {
          pan.value.x = data.pan.x || 0
          pan.value.y = data.pan.y || 0
        }
      } else if (data.mode === 'upload' && data.image_url) {
        // Don't auto-open upload mode either
        // mode.value = 'upload' // REMOVED
        uploadedImage.value = data.image_url
      }
    }
  },
  { immediate: true, deep: true }
)
</script>
