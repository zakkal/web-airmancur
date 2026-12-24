# Decoder Configuration - Wireframe

## UI Structure (Table/List Format)

```
┌──────────────────────────────────────────────────────────────────┐
│  🔧 Decoder Configuration                                        │
│                                                                   │
│  [➕ Add New Decoder]                                            │
│                                                                   │
│  ┌────────────────────────────────────────────────────────────┐ │
│  │ Decoder  │ Name           │ Description  │ Actions         │ │ ← Table header
│  ├────────────────────────────────────────────────────────────┤ │
│  │ Decoder 1│ Decoder Utama  │ Stage lights │ [Channels ▼]   │ │ ← Row 1 (collapsed)
│  │          │                │              │ [Edit] [Delete]│ │
│  └────────────────────────────────────────────────────────────┘ │
│                                                                   │
│  ┌────────────────────────────────────────────────────────────┐ │
│  │ Decoder  │ Name           │ Description  │ Actions         │ │
│  ├────────────────────────────────────────────────────────────┤ │
│  │ Decoder 2│ Decoder Pompa  │ Water pumps  │ [Channels ▲]   │ │ ← Row 2 (expanded)
│  │          │                │              │ [Edit] [Delete]│ │
│  ├────────────────────────────────────────────────────────────┤ │
│  │   → Decoder 2 - Channel 1   │ Pompa Kiri  │ [Edit][Del]  │ │ ← Nested channel row
│  │   → Decoder 2 - Channel 2   │ Pompa Kanan │ [Edit][Del]  │ │
│  │   → Decoder 2 - Channel 3   │ -           │ [Edit][Del]  │ │
│  │   ... (total 30 channels)   │             │              │ │
│  └────────────────────────────────────────────────────────────┘ │
│                                                                   │
│  ┌────────────────────────────────────────────────────────────┐ │
│  │ Decoder 3│ Decoder RGB    │ RGB Strip    │ [Channels ▼]   │ │ ← Row 3 (collapsed)
│  │          │                │              │ [Edit] [Delete]│ │
│  └────────────────────────────────────────────────────────────┘ │
└──────────────────────────────────────────────────────────────────┘
```

**Key Points:**
- Decoder ditampilkan sebagai **rows** dalam table
- Button **"Channels ▼"** untuk expand/collapse channel list
- Kalau di-expand, channel muncul sebagai **indented rows** di bawah decoder nya
- Format: `→ Decoder X - Channel Y` dengan action [Edit] [Delete]

## Modals

### 1. Add/Edit Decoder Modal
```
┌──────────────────────────────────────┐
│  Add Decoder                    [✕]  │
├──────────────────────────────────────┤
│  Nama Decoder:                       │
│  [________________]                  │
│                                      │
│  Keterangan:                         │
│  [________________]                  │
│                                      │
│  DMX Start Address:                  │
│  [___] (1-512)                       │
│                                      │
│  [Cancel]  [Save Decoder]            │
└──────────────────────────────────────┘
```

### 2. Edit Channel Modal
```
┌──────────────────────────────────────┐
│  Edit Channel - Decoder 1 Ch 10 [✕] │
├──────────────────────────────────────┤
│  Nama Channel:                       │
│  [________________]                  │
│                                      │
│  Type:                               │
│  ( ) Lamp (RGB - 3 DMX)              │
│  (•) Pump (Speed - 1 DMX)            │
│                                      │
│  Keterangan:                         │
│  [________________]                  │
│                                      │
│  [Cancel]  [Save Channel]            │
└──────────────────────────────────────┘
```

## Database Schema (Suggestion)

### decoders table
- id
- name (varchar) - "Decoder Utama"
- description (text) - "Untuk lampu stage"
- dmx_start_address (int) - 1, 31, 61, etc
- created_at
- updated_at

### decoder_channels table
- id
- decoder_id (foreign key)
- channel_number (1-30)
- name (varchar) - "Lampu Kiri", "Pompa Utama"
- type (enum: 'lamp', 'pump')
- description (text)
- created_at
- updated_at

## Features

1. **Collapsible/Expandable** - Decoder bisa di-collapse untuk hemat space
2. **Nested Channels** - Channel list muncul di dalam decoder (nested)
3. **Editable Names** - Nama decoder & channel bisa di-edit inline atau via modal
4. **Type Selection** - Channel bisa di-set sebagai Lamp (3 DMX) atau Pump (1 DMX)
5. **CRUD Operations**:
   - Add decoder
   - Edit decoder (nama, keterangan, DMX start address)
   - Delete decoder
   - Edit channel (nama, type, keterangan)
   - Delete channel (optional, karena 30 channel fixed)

## Alpine.js State (Component-based)

```javascript
{
  decoders: [
    {
      id: 1,
      name: 'Decoder Utama',
      description: 'Untuk lampu stage',
      dmx_start_address: 1,
      expanded: false,  // Collapse/expand state
      showChannels: false,  // Show channel list
      channels: [
        { number: 1, name: 'Lampu Kiri', type: 'lamp', description: '' },
        { number: 2, name: 'Lampu Kanan', type: 'lamp', description: '' },
        // ... channel 3-30
      ]
    }
  ],
  showAddModal: false,
  showEditChannelModal: false,
  editingChannel: null
}
```
