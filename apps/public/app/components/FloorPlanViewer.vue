<template>
  <div class="floor-plan-viewer">
    <!-- Floor Plan Section (shows after photos) -->
    <div v-if="hasFloorPlan" class="mt-8">
      <InkiBox class="relative overflow-hidden cursor-pointer group h-48" @click="openModal">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center">
          <div class="text-center">
            <svg class="w-12 h-12 mx-auto mb-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"
              />
            </svg>
            <p class="text-xl font-bold text-blue-900">Alaprajz megtekintése</p>
            <p class="text-sm text-blue-600 mt-1">{{ levelCount }} szint</p>
          </div>
        </div>
        <div class="absolute inset-0 bg-blue-600/0 group-hover:bg-blue-600/10 transition-colors" />
      </InkiBox>
    </div>

    <!-- Fullscreen Modal -->
    <Teleport to="body">
      <div
        v-if="showModal"
        class="fixed inset-0 z-[100] bg-black/80 flex items-center justify-center"
        @click.self="closeModal"
      >
        <div class="relative w-full h-full max-w-7xl max-h-screen p-8 flex flex-col">
          <!-- Header -->
          <div class="flex items-center justify-between mb-6 bg-white/10 backdrop-blur-md rounded-2xl p-4">
            <div class="flex items-center gap-4">
              <h2 class="text-2xl font-bold text-white">{{ title }} - Alaprajz</h2>

              <!-- Floor Selector -->
              <div v-if="floorPlanData.levels && floorPlanData.levels.length > 1" class="flex items-center gap-2">
                <select
                  v-model="currentLevelId"
                  class="px-4 py-2 rounded-lg bg-white/20 text-white border border-white/30 focus:outline-none focus:ring-2 focus:ring-white/50"
                >
                  <option v-for="level in floorPlanData.levels" :key="level.id" :value="level.id" class="text-gray-900">
                    {{ level.name }}
                  </option>
                </select>
              </div>
            </div>

            <button
              class="px-6 py-2 bg-white/20 hover:bg-white/30 text-white rounded-lg transition-colors flex items-center gap-2"
              @click="closeModal"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
              Bezárás
            </button>
          </div>

          <!-- Canvas Container -->
          <div class="flex-1 bg-white rounded-2xl overflow-hidden shadow-2xl">
            <div ref="canvasContainer" class="w-full h-full bg-slate-100 relative">
              <v-stage
                v-if="canvasContainer"
                ref="stage"
                :config="stageConfig"
                @wheel="handleWheel"
                @mousedown="handleMouseDown"
                @mousemove="handleMouseMove"
                @mouseup="handleMouseUp"
              >
                <v-layer>
                  <!-- Grid dots -->
                  <v-circle
                    v-for="(dot, index) in gridDots"
                    :key="`dot-${index}`"
                    :config="{
                      x: dot.x,
                      y: dot.y,
                      radius: 1,
                      fill: '#cbd5e1',
                      listening: false,
                    }"
                  />

                  <!-- Render closed room polygons with white background -->
                  <v-line
                    v-for="(polygon, index) in roomPolygons"
                    :key="`polygon-${index}`"
                    :config="{
                      points: polygon,
                      fill: '#ffffff',
                      stroke: 'transparent',
                      strokeWidth: 0,
                      closed: true,
                      listening: false,
                    }"
                  />

                  <!-- Render shapes for current level -->
                  <template v-for="shape in currentLevelShapes" :key="shape.id || Math.random()">
                    <!-- Walls -->
                    <v-line
                      v-if="shape.type === 'wall'"
                      :config="{
                        points: shape.points,
                        stroke: '#1e293b',
                        strokeWidth: 8 / zoom,
                        fill: shape.points.length >= 8 ? '#ffffff' : undefined,
                        closed: shape.points.length >= 8,
                        listening: false,
                      }"
                    />

                    <!-- Doors -->
                    <template v-if="shape.type === 'door'">
                      <v-line
                        :config="{
                          points: shape.points,
                          stroke: '#94a3b8',
                          strokeWidth: 4 / zoom,
                          listening: false,
                        }"
                      />
                      <v-arc
                        :config="{
                          x: shape.points[0],
                          y: shape.points[1],
                          innerRadius: 0,
                          outerRadius: Math.hypot(shape.points[2] - shape.points[0], shape.points[3] - shape.points[1]),
                          angle: 90,
                          rotation:
                            (Math.atan2(shape.points[3] - shape.points[1], shape.points[2] - shape.points[0]) * 180) /
                            Math.PI,
                          stroke: '#cbd5e1',
                          strokeWidth: 1 / zoom,
                          listening: false,
                        }"
                      />
                    </template>

                    <!-- Windows -->
                    <v-line
                      v-if="shape.type === 'window'"
                      :config="{
                        points: shape.points,
                        stroke: '#60a5fa',
                        strokeWidth: 6 / zoom,
                        listening: false,
                      }"
                    />

                    <!-- Furniture objects -->
                    <v-rect
                      v-if="
                        ['bed', 'table', 'chair', 'sofa', 'bathtub', 'toilet', 'sink', 'stove'].includes(shape.type)
                      "
                      :config="{
                        x: shape.x,
                        y: shape.y,
                        width: shape.width,
                        height: shape.height,
                        fill: getFurnitureColor(shape.type),
                        stroke: '#64748b',
                        strokeWidth: 1 / zoom,
                        rotation: shape.rotation || 0,
                        listening: false,
                      }"
                    />

                    <!-- Text labels -->
                    <v-text
                      v-if="shape.type === 'text'"
                      :config="{
                        x: shape.x,
                        y: shape.y,
                        text: shape.text,
                        fontSize: (shape.fontSize || 16) / zoom,
                        fill: '#1e293b',
                        listening: false,
                      }"
                    />
                  </template>

                  <!-- Wall length labels -->
                  <v-text
                    v-for="(measurement, index) in wallMeasurements"
                    :key="`measurement-${index}`"
                    :config="{
                      x: measurement.x,
                      y: measurement.y,
                      text: measurement.length,
                      fontSize: 12 / zoom,
                      fill: '#475569',
                      align: 'center',
                      rotation: measurement.rotation,
                      offsetX: 20,
                      offsetY: -5,
                      listening: false,
                    }"
                  />

                  <!-- Room area labels -->
                  <v-text
                    v-for="(room, index) in roomAreas"
                    :key="`area-${index}`"
                    :config="{
                      x: room.x,
                      y: room.y,
                      text: `${room.area} m²`,
                      fontSize: 16 / zoom,
                      fill: '#1e40af',
                      fontStyle: 'bold',
                      align: 'center',
                      offsetX: 30,
                      offsetY: 8,
                      listening: false,
                    }"
                  />
                </v-layer>
              </v-stage>

              <!-- Zoom Controls -->
              <div
                class="absolute bottom-6 right-6 bg-white/90 backdrop-blur-md rounded-2xl shadow-lg p-2 flex flex-col gap-2"
              >
                <button class="p-2 hover:bg-gray-100 rounded-lg transition-colors" title="Nagyítás" @click="zoomIn">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"
                    />
                  </svg>
                </button>
                <button
                  class="p-2 hover:bg-gray-100 rounded-lg transition-colors text-xs font-medium"
                  title="Visszaállítás"
                  @click="resetZoom"
                >
                  {{ Math.round(zoom * 100) }}%
                </button>
                <button class="p-2 hover:bg-gray-100 rounded-lg transition-colors" title="Kicsinyítés" @click="zoomOut">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM13 10H7"
                    />
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </Teleport>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import InkiBox from './Inki/Box.vue'

interface FloorPlanData {
  mode: 'draw' | 'upload'
  levels?: Array<{
    id: string | number
    name: string
    shapes: Shape[]
  }>
  zoom?: number
  pan?: { x: number; y: number }
  image_url?: string
}

interface Shape {
  id?: string | number
  type: string
  points?: number[]
  x?: number
  y?: number
  width?: number
  height?: number
  text?: string
  fontSize?: number
  rotation?: number
  level?: string | number
}

const props = defineProps<{
  floorPlanData?: FloorPlanData
  title?: string
}>()

const showModal = ref(false)
const canvasContainer = ref<HTMLDivElement>()
const stage = ref()

// State
const zoom = ref(1)
const stagePosition = ref({ x: 0, y: 0 })
const currentLevelId = ref<string | number>('')
const isDragging = ref(false)
const lastPointerPosition = ref({ x: 0, y: 0 })

// Computed
const hasFloorPlan = computed(() => {
  const result =
    props.floorPlanData &&
    props.floorPlanData.mode === 'draw' &&
    props.floorPlanData.levels &&
    props.floorPlanData.levels.length > 0
  return result
})

const levelCount = computed(() => {
  return props.floorPlanData?.levels?.length || 0
})

const currentLevelShapes = computed(() => {
  if (
    !props.floorPlanData?.levels ||
    currentLevelId.value === '' ||
    currentLevelId.value === null ||
    currentLevelId.value === undefined
  ) {
    return []
  }

  // Use loose equality to handle number vs string comparison
  const level = props.floorPlanData.levels.find((l) => l.id == currentLevelId.value)
  return level?.shapes || []
})

const stageConfig = computed(() => ({
  width: canvasContainer.value?.clientWidth || 800,
  height: canvasContainer.value?.clientHeight || 600,
  scaleX: zoom.value,
  scaleY: zoom.value,
  x: stagePosition.value.x,
  y: stagePosition.value.y,
  draggable: false,
}))

const gridDots = computed(() => {
  const dots: Array<{ x: number; y: number }> = []
  const spacing = 20
  const width = canvasContainer.value?.clientWidth || 800
  const height = canvasContainer.value?.clientHeight || 600

  for (let x = 0; x < width; x += spacing) {
    for (let y = 0; y < height; y += spacing) {
      dots.push({ x, y })
    }
  }
  return dots
})

// Calculate room areas and closed polygons by grouping connected wall segments
const roomPolygons = computed(() => {
  const polygons: number[][] = []

  // Get all wall segments
  const walls = currentLevelShapes.value.filter((s) => s.type === 'wall' && s.points)

  if (walls.length === 0) return polygons

  // Group walls into closed polygons
  const used = new Set<number>()

  walls.forEach((startWall, startIdx) => {
    if (used.has(startIdx)) return

    const polygon: number[] = []
    let currentWall = startWall
    let currentIdx = startIdx
    const startPoint = [currentWall.points![0], currentWall.points![1]]

    // Try to build a closed polygon
    polygon.push(...startPoint)
    used.add(currentIdx)

    let iterations = 0
    const maxIterations = 20

    while (iterations < maxIterations) {
      iterations++

      // Get end point of current wall
      const endPoint = [
        currentWall.points![currentWall.points!.length - 2],
        currentWall.points![currentWall.points!.length - 1],
      ]

      polygon.push(...endPoint)

      // Check if we've closed the loop
      if (Math.abs(endPoint[0] - startPoint[0]) < 5 && Math.abs(endPoint[1] - startPoint[1]) < 5) {
        polygons.push(polygon)
        break
      }

      // Find next connected wall
      let foundNext = false
      for (let i = 0; i < walls.length; i++) {
        if (used.has(i)) continue

        const wall = walls[i]
        const wallStart = [wall.points![0], wall.points![1]]
        const wallEnd = [wall.points![wall.points!.length - 2], wall.points![wall.points!.length - 1]]

        // Check if this wall connects to our current end point
        if (Math.abs(wallStart[0] - endPoint[0]) < 5 && Math.abs(wallStart[1] - endPoint[1]) < 5) {
          currentWall = wall
          currentIdx = i
          used.add(i)
          foundNext = true
          break
        }
        // Check reversed connection
        if (Math.abs(wallEnd[0] - endPoint[0]) < 5 && Math.abs(wallEnd[1] - endPoint[1]) < 5) {
          // Reverse the wall points
          currentWall = { ...wall, points: [...wall.points!].reverse() }
          currentIdx = i
          used.add(i)
          foundNext = true
          break
        }
      }

      if (!foundNext) break
    }
  })

  return polygons
})

// Calculate room areas from polygons
const roomAreas = computed(() => {
  const areas: Array<{ x: number; y: number; area: number }> = []

  // Calculate area for each polygon
  roomPolygons.value.forEach((points, _idx) => {
    if (points.length >= 6) {
      // At least 3 points (6 coordinates)
      // Calculate area using Shoelace formula
      let area = 0
      for (let i = 0; i < points.length - 2; i += 2) {
        const x1 = points[i]
        const y1 = points[i + 1]
        const x2 = points[(i + 2) % points.length]
        const y2 = points[(i + 3) % points.length]
        area += x1 * y2 - x2 * y1
      }
      area = Math.abs(area / 2)

      // Convert pixels to m² (50 pixels = 1 meter, same as editor)
      const pixelsPerMeter = 50
      const areaInSquareMeters = area / (pixelsPerMeter * pixelsPerMeter)

      // Calculate centroid for label placement
      let cx = 0
      let cy = 0
      for (let i = 0; i < points.length; i += 2) {
        cx += points[i]
        cy += points[i + 1]
      }
      cx /= points.length / 2
      cy /= points.length / 2

      areas.push({
        x: cx,
        y: cy,
        area: Math.round(areaInSquareMeters * 10) / 10,
      })
    }
  })

  return areas
})

// Calculate wall measurements
const wallMeasurements = computed(() => {
  const measurements: Array<{ x: number; y: number; length: string; rotation: number }> = []
  const pixelsPerMeter = 50

  currentLevelShapes.value.forEach((shape) => {
    if (shape.type === 'wall' && shape.points && shape.points.length >= 4) {
      // Calculate length of the wall segment
      const x1 = shape.points[0]
      const y1 = shape.points[1]
      const x2 = shape.points[shape.points.length - 2]
      const y2 = shape.points[shape.points.length - 1]

      const pixels = Math.sqrt(Math.pow(x2 - x1, 2) + Math.pow(y2 - y1, 2))
      const meters = (pixels / pixelsPerMeter).toFixed(2)

      // Calculate midpoint for label
      const mx = (x1 + x2) / 2
      const my = (y1 + y2) / 2

      // Calculate rotation to align with wall
      const rotation = (Math.atan2(y2 - y1, x2 - x1) * 180) / Math.PI

      measurements.push({
        x: mx,
        y: my,
        length: `${meters} m`,
        rotation: rotation,
      })
    }
  })

  return measurements
})

// Methods
const openModal = () => {
  showModal.value = true
  // Set initial level
  if (props.floorPlanData?.levels && props.floorPlanData.levels.length > 0) {
    currentLevelId.value = props.floorPlanData.levels[0].id
  }
  // Load saved zoom and pan
  if (props.floorPlanData?.zoom) {
    zoom.value = props.floorPlanData.zoom
  }
  if (props.floorPlanData?.pan) {
    stagePosition.value = { ...props.floorPlanData.pan }
  }
}

const closeModal = () => {
  showModal.value = false
}

const zoomIn = () => {
  zoom.value = Math.min(zoom.value + 0.1, 3)
}

const zoomOut = () => {
  zoom.value = Math.max(zoom.value - 0.1, 0.2)
}

const resetZoom = () => {
  zoom.value = 1
  stagePosition.value = { x: 0, y: 0 }
}

interface KonvaStage {
  scaleX: () => number
  x: () => number
  y: () => number
  getPointerPosition: () => { x: number; y: number }
}

interface KonvaEvent {
  evt: WheelEvent & MouseEvent
  target: { getStage: () => KonvaStage }
}

const handleWheel = (e: KonvaEvent) => {
  e.evt.preventDefault()

  const scaleBy = 1.05
  const konvaStage = e.target.getStage()
  const oldScale = konvaStage.scaleX()
  const pointer = konvaStage.getPointerPosition()

  const mousePointTo = {
    x: (pointer.x - konvaStage.x()) / oldScale,
    y: (pointer.y - konvaStage.y()) / oldScale,
  }

  const newScale = e.evt.deltaY > 0 ? oldScale / scaleBy : oldScale * scaleBy
  zoom.value = Math.max(0.2, Math.min(3, newScale))

  const newPos = {
    x: pointer.x - mousePointTo.x * zoom.value,
    y: pointer.y - mousePointTo.y * zoom.value,
  }

  stagePosition.value = newPos
}

const handleMouseDown = (e: KonvaEvent) => {
  if (e.evt.button === 0) {
    // Left click
    isDragging.value = true
    const konvaStage = e.target.getStage()
    const pos = konvaStage.getPointerPosition()
    lastPointerPosition.value = pos
  }
}

const handleMouseMove = (e: KonvaEvent) => {
  if (!isDragging.value) return

  const konvaStage = e.target.getStage()
  const pos = konvaStage.getPointerPosition()

  const dx = pos.x - lastPointerPosition.value.x
  const dy = pos.y - lastPointerPosition.value.y

  stagePosition.value = {
    x: stagePosition.value.x + dx,
    y: stagePosition.value.y + dy,
  }

  lastPointerPosition.value = pos
}

const handleMouseUp = () => {
  isDragging.value = false
}

const getFurnitureColor = (type: string) => {
  const colors: Record<string, string> = {
    bed: '#fbbf24',
    chair: '#f59e0b',
    sofa: '#f97316',
    table: '#d97706',
    bathtub: '#06b6d4',
    toilet: '#0891b2',
    sink: '#0e7490',
    stove: '#ef4444',
  }
  return colors[type] || '#94a3b8'
}
</script>

<style scoped>
.floor-plan-viewer {
  /* Add any custom styles */
}
</style>
