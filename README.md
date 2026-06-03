# WorldCraft Online - HTML5 Edition

Standalone HTML5 version of WorldCraft map editor with JavaScript map compiler and Super Size mode.

## Features

### 1. **Standalone HTML Application**
- Pure HTML5 with no PHP dependencies
- Runs entirely in the browser
- No server-side processing required
- Works offline after initial load

### 2. **Super Size Mode**
- **Toggle Button**: Orange button in toolbar to enable/disable
- **Unlimited Dimensions**: When enabled, removes canvas size restrictions
  - OFF: Limited to 1288×568 pixels
  - ON: Unlimited editing area (Infinity dimensions)
- **Real-time Toggle**: Switch on/off without reloading
- **Visual Indicator**: Button changes color when active (red when ON)

### 3. **JavaScript Map Compiler**
- Based on VHLT V34 architecture
- **Features**:
  - Parse Hack map format to JavaScript objects
  - Extract brush geometry and planes
  - Optimize coplanar faces
  - Export to JSON or binary format
  - Import/export for cross-browser compatibility
  - Full compilation logging

### 4. **Core Editor Functionality**
- Create and manipulate map elements (walls, objects, crates)
- 3D canvas support
- Drag-and-drop interface
- Texture management
- Entity properties
- Z-index layer control

## Files

- **index.html** - Main application file with all UI and core logic
- **compiler.js** - Map compilation engine
- **canvas3D.js** - 3D rendering (existing)
- **glMatrix-0.9.5.min.js** - Matrix math library (existing)

## Usage

### Running the Application
1. Open `index.html` in any modern web browser
2. Use the editor to create/modify maps
3. Toggle "Super Size" mode to remove editing area limits

### Using the Compiler
```javascript
// Create compiler instance
const compiler = new MapCompiler();

// Parse map data
compiler.parseMapData(mapTextContent);

// Compile
const result = compiler.compile();

// Export
if (result.success) {
  const json = compiler.exportJSON();
  // or
  const binary = compiler.exportBinary();
}
```

### Super Size Mode API
```javascript
// Check current mode
console.log(superSizeMode); // true/false

// Current limits
console.log(superSizeMaxWidth, superSizeMaxHeight);
// When ON: Infinity, Infinity
// When OFF: 1288, 568
```

## Technical Details

### Super Size Implementation
The Super Size mode works by dynamically updating boundary limits:

```javascript
// Normal mode (OFF)
superSizeMaxWidth = 1288;
superSizeMaxHeight = 568;

// Super Size mode (ON)
superSizeMaxWidth = Infinity;
superSizeMaxHeight = Infinity;
```

All drag operations check against these limits, allowing unlimited canvas size when enabled.

### Compiler Architecture

**MapCompiler Class** provides:
- `parseMapData(text)` - Parse map file format
- `compile()` - Optimize and validate
- `exportJSON()` - Export as JSON
- `exportBinary()` - Export as base64 binary
- `importBinary(data)` - Import binary data
- `getReport()` - Get compilation statistics

**Supported Operations**:
- Entity validation
- Brush geometry calculation
- Texture extraction
- Plane deduplication
- Bounding box computation

## Browser Compatibility

- Chrome/Chromium 60+
- Firefox 55+
- Safari 11+
- Edge 79+
- Any browser with HTML5 Canvas support

## Dependencies

- **glMatrix** - For 3D math operations
- **canvas3D.js** - For 3D rendering

No external API calls or server requirements.

## Keyboard/Mouse Controls

- **Left Click + Drag**: Move map elements
- **Scroll**: Pan canvas
- **Orange Button**: Toggle Super Size Mode

## Known Limitations

- Texture loading requires local file serving or CORS-enabled server
- Binary export is base64 encoded (larger file size)
- 3D viewport fixed at 512×512 (scalable via CSS)

## Future Enhancements

- Keyboard shortcuts for common operations
- Undo/Redo system
- Real-time 3D preview of all elements
- Sky and ground texture editing UI
- Import/Export additional formats (RMF, MAP, VMF)
- Plugin system for custom compilers

## License

This project is a modernization of the original WorldCraft Editor.

## Notes

- Super Size mode has **no performance penalties** - it's just a limit removal
- The compiler uses JavaScript's `Infinity` value for unlimited dimensions
- All operations are performed client-side for maximum performance
