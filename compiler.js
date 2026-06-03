/**
 * WorldCraft Map Compiler - JavaScript Implementation
 * Based on VHLT V34 compiler architecture
 * Converts Hack map format to JavaScript-compatible format
 */

class MapCompiler {
  constructor() {
    this.mapData = {
      entities: [],
      brushes: [],
      models: [],
      textures: [],
      lightmaps: []
    };
    this.log = [];
  }

  /**
   * Parse map data from text format
   */
  parseMapData(mapText) {
    this.log.push('Starting map parsing...');
    
    const lines = mapText.split('\n');
    let currentEntity = null;
    let currentBrush = null;
    
    for (let i = 0; i < lines.length; i++) {
      const line = lines[i].trim();
      
      if (line.startsWith('{')) {
        currentEntity = {
          brushes: [],
          properties: {}
        };
      } else if (line.startsWith('}')) {
        if (currentBrush) {
          if (currentEntity) {
            currentEntity.brushes.push(currentBrush);
          }
          currentBrush = null;
        } else if (currentEntity) {
          this.mapData.entities.push(currentEntity);
          currentEntity = null;
        }
      } else if (line.includes('=')) {
        // Parse property
        const [key, value] = line.split('=').map(s => s.trim().replace(/"/g, ''));
        if (currentEntity) {
          currentEntity.properties[key] = value;
        }
      } else if (line.startsWith('(')) {
        // Parse brush plane
        if (!currentBrush) {
          currentBrush = { planes: [], texture: null };
        }
        const plane = this.parsePlane(line);
        if (plane) {
          currentBrush.planes.push(plane);
        }
      }
    }
    
    this.log.push(`Parsed ${this.mapData.entities.length} entities`);
    return true;
  }

  /**
   * Parse plane definition from map format
   */
  parsePlane(planeStr) {
    try {
      // Format: ( x1 y1 z1 ) ( x2 y2 z2 ) ( x3 y3 z3 ) texture [ tx ty tz ] [ scale ]
      const match = planeStr.match(/\(\s*([-\d.]+)\s+([-\d.]+)\s+([-\d.]+)\s*\)\s*\(\s*([-\d.]+)\s+([-\d.]+)\s+([-\d.]+)\s*\)\s*\(\s*([-\d.]+)\s+([-\d.]+)\s+([-\d.]+)\s*\)/);
      
      if (match) {
        return {
          p1: [parseFloat(match[1]), parseFloat(match[2]), parseFloat(match[3])],
          p2: [parseFloat(match[4]), parseFloat(match[5]), parseFloat(match[6])],
          p3: [parseFloat(match[7]), parseFloat(match[8]), parseFloat(match[9])]
        };
      }
    } catch (e) {
      this.log.push(`Error parsing plane: ${e.message}`);
    }
    return null;
  }

  /**
   * Compile map data to optimized format
   */
  compile() {
    this.log.push('Starting compilation...');
    
    try {
      // Step 1: Validate all entities
      this.validateEntities();
      
      // Step 2: Build brush faces
      this.buildBrushes();
      
      // Step 3: Extract textures
      this.extractTextures();
      
      // Step 4: Optimize geometry
      this.optimizeGeometry();
      
      this.log.push('Compilation complete!');
      return {
        success: true,
        data: this.mapData,
        log: this.log
      };
    } catch (error) {
      this.log.push(`Compilation error: ${error.message}`);
      return {
        success: false,
        error: error.message,
        log: this.log
      };
    }
  }

  /**
   * Validate entity data
   */
  validateEntities() {
    this.log.push(`Validating ${this.mapData.entities.length} entities...`);
    
    for (let i = 0; i < this.mapData.entities.length; i++) {
      const entity = this.mapData.entities[i];
      
      // Check required properties
      if (!entity.properties['classname']) {
        this.log.push(`Warning: Entity ${i} missing classname`);
      }
      
      // Validate brushes
      if (entity.brushes.length === 0 && entity.properties['classname'] !== 'worldspawn') {
        this.log.push(`Info: Entity ${i} has no brushes`);
      }
    }
  }

  /**
   * Build brush faces from plane definitions
   */
  buildBrushes() {
    this.log.push('Building brushes...');
    
    let brushCount = 0;
    for (const entity of this.mapData.entities) {
      for (const brush of entity.brushes) {
        if (brush.planes && brush.planes.length >= 3) {
          // Calculate brush bounds and faces
          this.calculateBrushGeometry(brush);
          brushCount++;
        }
      }
    }
    
    this.log.push(`Built ${brushCount} brushes`);
  }

  /**
   * Calculate brush geometry
   */
  calculateBrushGeometry(brush) {
    if (!brush.planes || brush.planes.length < 3) return;
    
    // Find bounding box
    let minX = Infinity, minY = Infinity, minZ = Infinity;
    let maxX = -Infinity, maxY = -Infinity, maxZ = -Infinity;
    
    for (const plane of brush.planes) {
      for (const point of [plane.p1, plane.p2, plane.p3]) {
        minX = Math.min(minX, point[0]);
        minY = Math.min(minY, point[1]);
        minZ = Math.min(minZ, point[2]);
        maxX = Math.max(maxX, point[0]);
        maxY = Math.max(maxY, point[1]);
        maxZ = Math.max(maxZ, point[2]);
      }
    }
    
    brush.bounds = {
      min: [minX, minY, minZ],
      max: [maxX, maxY, maxZ],
      size: [maxX - minX, maxY - minY, maxZ - minZ]
    };
  }

  /**
   * Extract texture information
   */
  extractTextures() {
    this.log.push('Extracting textures...');
    
    const textureSet = new Set();
    for (const entity of this.mapData.entities) {
      for (const brush of entity.brushes) {
        if (brush.texture) {
          textureSet.add(brush.texture);
        }
      }
    }
    
    this.mapData.textures = Array.from(textureSet);
    this.log.push(`Found ${this.mapData.textures.length} textures`);
  }

  /**
   * Optimize geometry by merging compatible faces
   */
  optimizeGeometry() {
    this.log.push('Optimizing geometry...');
    
    // Merge coplanar faces
    let mergeCount = 0;
    
    for (const entity of this.mapData.entities) {
      for (const brush of entity.brushes) {
        if (!brush.planes) continue;
        
        // Simple optimization: mark and skip duplicate planes
        const planeSigs = new Set();
        const uniquePlanes = [];
        
        for (const plane of brush.planes) {
          const sig = this.planeSig(plane);
          if (!planeSigs.has(sig)) {
            planeSigs.add(sig);
            uniquePlanes.push(plane);
          } else {
            mergeCount++;
          }
        }
        
        brush.planes = uniquePlanes;
      }
    }
    
    this.log.push(`Merged ${mergeCount} duplicate planes`);
  }

  /**
   * Generate plane signature for deduplication
   */
  planeSig(plane) {
    const round = (n) => Math.round(n * 100) / 100;
    return `${round(plane.p1[0])},${round(plane.p1[1])},${round(plane.p1[2])}-${round(plane.p2[0])},${round(plane.p2[1])},${round(plane.p2[2])}-${round(plane.p3[0])},${round(plane.p3[1])},${round(plane.p3[2])}`;
  }

  /**
   * Export compiled map to JSON
   */
  exportJSON() {
    return JSON.stringify({
      version: 1,
      entities: this.mapData.entities,
      textures: this.mapData.textures,
      log: this.log
    }, null, 2);
  }

  /**
   * Export compiled map to binary format
   */
  exportBinary() {
    const json = JSON.stringify({
      version: 1,
      entities: this.mapData.entities,
      textures: this.mapData.textures
    });
    
    // Convert to base64 for storage
    return btoa(json);
  }

  /**
   * Import from binary format
   */
  importBinary(binaryData) {
    try {
      const json = atob(binaryData);
      const data = JSON.parse(json);
      
      this.mapData.entities = data.entities || [];
      this.mapData.textures = data.textures || [];
      
      this.log.push('Binary data imported successfully');
      return true;
    } catch (e) {
      this.log.push(`Error importing binary: ${e.message}`);
      return false;
    }
  }

  /**
   * Get compilation report
   */
  getReport() {
    return {
      entities: this.mapData.entities.length,
      brushes: this.mapData.entities.reduce((sum, e) => sum + (e.brushes ? e.brushes.length : 0), 0),
      textures: this.mapData.textures.length,
      log: this.log
    };
  }
}

/**
 * Global compiler instance
 */
let globalCompiler = null;

/**
 * Compile map from textarea
 */
function compileMap() {
  const mapText = document.getElementById('mess').value;
  
  if (!mapText.trim()) {
    alert('No map data to compile');
    return;
  }
  
  globalCompiler = new MapCompiler();
  globalCompiler.parseMapData(mapText);
  const result = globalCompiler.compile();
  
  if (result.success) {
    console.log('Map compiled successfully');
    console.log(globalCompiler.getReport());
    alert('Map compiled successfully! Check console for details.');
  } else {
    alert(`Compilation failed: ${result.error}`);
  }
}

/**
 * Export compiled map
 */
function exportCompiledMap(format = 'json') {
  if (!globalCompiler) {
    alert('No compiled map data');
    return;
  }
  
  let data;
  let filename = 'map';
  
  if (format === 'json') {
    data = globalCompiler.exportJSON();
    filename += '.json';
  } else if (format === 'binary') {
    data = globalCompiler.exportBinary();
    filename += '.bin';
  } else {
    return;
  }
  
  // Create download
  const blob = new Blob([data], { type: 'application/octet-stream' });
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = filename;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  URL.revokeObjectURL(url);
}

/**
 * Load and compile map from file
 */
function loadAndCompileMap(file) {
  const reader = new FileReader();
  
  reader.onload = function(e) {
    const content = e.target.result;
    document.getElementById('mess').value = content;
    compileMap();
  };
  
  reader.readAsText(file);
}

console.log('Map Compiler loaded successfully');
