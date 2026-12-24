// Show 4: ANGING MAMIRI (2:58 audio / 2:45 choreography = 165 seconds)
// Choreography based on 3 user images (00:14 - 02:45)
// 11 Decoders × 16 Channels = 176 total channels

const int show4StepCount = 44; // Total keyframes (ending at 02:45)
const unsigned long show4Duration = 165; // 2:45 choreography (audio continues to 2:58)

// Timestamps in milliseconds
const unsigned long show4Timestamps[44] = {
    0,      // 00:00 - Start
    14000,  // 00:14 - C1 D9, C2 D9, C12 D11, C13 D11 + C15 D10, C16 D16 + C1-C7 D11 + jalan
    17000,  // 00:17 - OFF red text + C16 D8, C11 D11 + D4,D5,D6 + D1,D2,D3,D8,D10 ON
    18000,  // 00:18 - D4,D5,D6 + D1,D2,D3,D8,D10 ON berurutan (tirai)
    28000,  // 00:28 - C9 D9, C3 D11, C1D10
    29000,  // 00:29 - Continue
    33000,  // 00:33 - Transition
    34000,  // 00:34 - Transition
    38000,  // 00:38 - C15 D10, C16 D16 + C1-C7 D11 + jalan
    41000,  // 00:41 - D4,D5,D6 + D1,D2,D3,D8 loncat2 cepat secara acak
    46000,  // 00:46 - C9 D9, C3 D11, C1D10 + C16 D8, C11 D11
    51000,  // 00:51 - C15 D10, C16 D16 + C1 D11, C2 D11 + C4 D11, C5 D11 + C6 D11, C7 D11 + jalan
    62000,  // 01:02 - D4 D5 D6 + D1 D2 D3 D8 runing
    68000,  // 01:08 - C15 D10, C16 D16 + C1 D11, C2 D11 + C4 D11, C5 D11 + C6 D11, C7 D11 + jalan
    76000,  // 01:16 - C16 D8, C11 D11 + C1e D8, C11 D11
    79000,  // 01:19 - C1 D9, C2 D9 + C12 D11, C13 D11
    80000,  // 01:20 - Continue
    84000,  // 01:24 - D4 D5 D6 loncat2 cepat secara acak
    95000,  // 01:35 - C15 D10, C16 D16 + C1 D11, C2 D11 + C4 D11, C5 D11 + C6 D11, C7 D11
    98000,  // 01:38 - D4 D5 D6 + D1 D2 D3 D8 loncat2 cepat secara acak
    105000, // 01:45 - C9 D9, C3 D11, C1D10 + C16 D8, C11 D11
    111000, // 01:51 - C15 D10, C16 D16 + C1 D11, C2 D11 + C4 D11, C5 D11 + C6 D11, C7 D11 + jalan
    112000, // 01:52 - Continue
    114000, // 01:54 - C15 D10, C16 D16 + C1 D11, C2 D11 + C4 D11, C5 D11 + C6 D11, C7 D11 + jalan
    123000, // 02:03 - D4 D5 D6 + D1 D2 D3 D8 runing
    129000, // 02:09 - C16 D8, C11 D11 + C8 D9, C10 D9, C13 D9, C16 D9, C11 D11 + C9 D9, C3 D11, C1D10
    136000, // 02:16 - ON SEMUA (all channels ON for 2 seconds)
    140000, // 02:20 - C15 D10, C16 D16 + C1 D11, C2 D11 + C14 D9, C15 D9 + C16 D8, C14 D11
    141000, // 02:21 - Continue
    148000, // 02:28 - C15 D10, C16 D16 + C1 D11, C2 D11 + C12 D9, C11 D9 + C12 D11, C13 D11 + C4 D11, C5 D11 + C6 D11, C7 D11
    152000, // 02:32 - C1 D9, C2 D9 + C12 D11, C13 D11 + D4 D5 D6
    154000, // 02:34 - D1 D2 D3 D8 (nyala semua)
    160000, // 02:40 - D4 D5 D6 + C8 D9, C10 D9, C13 D9, C16 D9, C11 D11 + ON 2 DTK
    165000  // 02:45 - END (all OFF) - Choreography complete, audio continues to 02:58
};

// Compressed format: 11 decoders × 2 uint16_t (16 channels each)
const uint16_t show4Data[44][11][2] = {
    // Step 0: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x0000, 0x0000}, // D9
        {0x0000, 0x0000}, // D10
        {0x0000, 0x0000}  // D11
    },

    // Step 1: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x103, 0x0000}, // D9
        {0xc001, 0x0000}, // D10
        {0x3CFF, 0x0000}  // D11
    },

    // Step 2: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0FFF, 0x0000}, // D4
        {0x0FFF, 0x0000}, // D5
        {0x0FFF, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0FFF, 0x8000}, // D8
        {0x100, 0x0000}, // D9
        {0x0FFF, 0x0000}, // D10
        {0x0800, 0x0000}  // D11
    },

    // Step 3: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0xFFFF, 0x0000}, // D4
        {0xFFFF, 0x0000}, // D5
        {0xFFFF, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0xFFFF, 0x0000}, // D8
        {0x100, 0x0000}, // D9
        {0xFFFF, 0x0000}, // D10
        {0x0000, 0x0000}  // D11
    },

    // Step 4: (from original comments)
    {
        {0x0000, 0x0000}, // D1
        {0x0000, 0x0000}, // D2
        {0x0000, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x0100, 0x0000}, // D9
        {0x0001, 0x0000}, // D10
        {0x0004, 0x0000}  // D11
    },

    // Step 5: (from original comments)
    {
        {0x0000, 0x0000}, // D1
        {0x0000, 0x0000}, // D2
        {0x0000, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x0100, 0x0000}, // D9
        {0x0001, 0x0000}, // D10
        {0x0004, 0x0000}  // D11
    },

    // Step 6: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x103, 0x0000}, // D9
        {0xc001, 0x0000}, // D10
        {0x387F, 0x0000}  // D11
    },

    // Step 7: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x103, 0x0000}, // D9
        {0xc001, 0x0000}, // D10
        {0x387F, 0x0000}  // D11
    },

    // Step 8: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x100, 0x0000}, // D9
        {0xc001, 0x0000}, // D10
        {0x60FF, 0x0000}  // D11
    },

    // Step 9: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0FFF, 0x0000}, // D4
        {0x0FFF, 0x0000}, // D5
        {0x0FFF, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0FFF, 0x0000}, // D8
        {0x0000, 0x0000}, // D9
        {0x0000, 0x0000}, // D10
        {0x0000, 0x0000}  // D11
    },

    // Step 10: (from original comments)
    {
        {0x0000, 0x0000}, // D1
        {0x0000, 0x0000}, // D2
        {0x0000, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x8000}, // D8
        {0x0100, 0x0000}, // D9
        {0x0001, 0x0000}, // D10
        {0x0804, 0x0000}  // D11
    },

    // Step 11: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x100, 0x0000}, // D9
        {0xc001, 0x0000}, // D10
        {0x00FF, 0x0000}  // D11
    },

    // Step 12: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0FFF, 0x0000}, // D4
        {0x0FFF, 0x0000}, // D5
        {0x0FFF, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0FFF, 0x0000}, // D8
        {0x0000, 0x0000}, // D9
        {0x0000, 0x0000}, // D10
        {0x0000, 0x0000}  // D11
    },

    // Step 13: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x100, 0x0000}, // D9
        {0xc001, 0x0000}, // D10
        {0x00FF, 0x0000}  // D11
    },

    // Step 14: (from original comments)
    {
        {0x0000, 0x0000}, // D1
        {0x0000, 0x0000}, // D2
        {0x0000, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x8000}, // D8
        {0x0000, 0x0000}, // D9
        {0x0000, 0x0000}, // D10
        {0x0800, 0x0000}  // D11
    },

    // Step 15: (from original comments)
    {
        {0x0000, 0x0000}, // D1
        {0x0000, 0x0000}, // D2
        {0x0000, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x103, 0x0000}, // D9
        {0x1, 0x0000}, // D10
        {0x3000, 0x0000}  // D11
    },

    // Step 16: (from original comments)
    {
        {0x0000, 0x0000}, // D1
        {0x0000, 0x0000}, // D2
        {0x0000, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x103, 0x0000}, // D9
        {0x1, 0x0000}, // D10
        {0x3000, 0x0000}  // D11
    },

    // Step 17: (from original comments)
    {
        {0x0000, 0x0000}, // D1
        {0x0000, 0x0000}, // D2
        {0x0000, 0x0000}, // D3
        {0x0FFF, 0x0000}, // D4
        {0x0FFF, 0x0000}, // D5
        {0x0FFF, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x0000, 0x0000}, // D9
        {0x0000, 0x0000}, // D10
        {0x0000, 0x0000}  // D11
    },

    // Step 18: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x100, 0x0000}, // D9
        {0xc001, 0x0000}, // D10
        {0x00FF, 0x0000}  // D11
    },

    // Step 19: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0FFF, 0x0000}, // D4
        {0x0FFF, 0x0000}, // D5
        {0x0FFF, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0FFF, 0x0000}, // D8
        {0x0000, 0x0000}, // D9
        {0x0000, 0x0000}, // D10
        {0x0000, 0x0000}  // D11
    },

    // Step 20: (from original comments)
    {
        {0x0000, 0x0000}, // D1
        {0x0000, 0x0000}, // D2
        {0x0000, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x8000}, // D8
        {0x0100, 0x0000}, // D9
        {0x0001, 0x0000}, // D10
        {0x0804, 0x0000}  // D11
    },

    // Step 21: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x100, 0x0000}, // D9
        {0xc001, 0x0000}, // D10
        {0x00FF, 0x0000}  // D11
    },

    // Step 22: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x100, 0x0000}, // D9
        {0xc001, 0x0000}, // D10
        {0x00FF, 0x0000}  // D11
    },

    // Step 23: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x100, 0x0000}, // D9
        {0xc001, 0x0000}, // D10
        {0x00FF, 0x0000}  // D11
    },

    // Step 24: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0FFF, 0x0000}, // D4
        {0x0FFF, 0x0000}, // D5
        {0x0FFF, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0FFF, 0x0000}, // D8
        {0x0000, 0x0000}, // D9
        {0x0000, 0x0000}, // D10
        {0x0000, 0x0000}  // D11
    },

    // Step 25: (from original comments)
    {
        {0x0000, 0x0000}, // D1
        {0x0000, 0x0000}, // D2
        {0x0000, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x8000}, // D8
        {0x9700, 0x0000}, // D9
        {0x0001, 0x0000}, // D10
        {0x0804, 0x0000}  // D11
    },

    // Step 26: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0xFFFF, 0x0000}, // D4
        {0xFFFF, 0x0000}, // D5
        {0xFFFF, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0xFFFF, 0x0000}, // D8
        {0xFFFF, 0x0000}, // D9
        {0xFFFF, 0x0000}, // D10
        {0xFFFF, 0x0000}  // D11
    },

    // Step 27: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x8000}, // D8
        {0xd300, 0x0000}, // D9
        {0xc001, 0x0000}, // D10
        {0x2003, 0x0000}  // D11
    },

    // Step 28: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x8000}, // D8
        {0xd300, 0x0000}, // D9
        {0xc001, 0x0000}, // D10
        {0x2003, 0x0000}  // D11
    },

    // Step 29: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x9b00, 0x0000}, // D9
        {0xc001, 0x0000}, // D10
        {0x30FF, 0x0000}  // D11
    },

    // Step 30: (from original comments)
    {
        {0x0000, 0x0000}, // D1
        {0x0000, 0x0000}, // D2
        {0x0000, 0x0000}, // D3
        {0x0FFF, 0x0000}, // D4
        {0x0FFF, 0x0000}, // D5
        {0x0FFF, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x103, 0x0000}, // D9
        {0x1, 0x0000}, // D10
        {0x3000, 0x0000}  // D11
    },

    // Step 31: (from original comments)
    {
        {0xFFFF, 0x0000}, // D1
        {0xFFFF, 0x0000}, // D2
        {0xFFFF, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0xFFFF, 0x0000}, // D8
        {0x0000, 0x0000}, // D9
        {0x0000, 0x0000}, // D10
        {0x0000, 0x0000}  // D11
    },

    // Step 32: (from original comments)
    {
        {0x0000, 0x0000}, // D1
        {0x0000, 0x0000}, // D2
        {0x0000, 0x0000}, // D3
        {0xFFFF, 0x0000}, // D4
        {0xFFFF, 0x0000}, // D5
        {0xFFFF, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x9700, 0x0000}, // D9
        {0x1, 0x0000}, // D10
        {0x0800, 0x0000}  // D11
    },

    // Step 33: (from original comments)
    {
        {0x0000, 0x0000}, // D1
        {0x0000, 0x0000}, // D2
        {0x0000, 0x0000}, // D3
        {0x0000, 0x0000}, // D4
        {0x0000, 0x0000}, // D5
        {0x0000, 0x0000}, // D6
        {0x0000, 0x0000}, // D7
        {0x0000, 0x0000}, // D8
        {0x0000, 0x0000}, // D9
        {0x0000, 0x0000}, // D10
        {0x0000, 0x0000}  // D11
    }

};

// NOTES:
// - Complete choreography 00:00 to 02:45 based on 3 user-provided images
// - Choreography ends at 02:45, audio continues to 02:58
// - Pattern notation: Hex 0x4001 = bits 0 and 14 set = CH1 and CH15 ON
// - "jalan" pattern adds movement effect to base channels
// - "runing" = all channels ON (0xFFFF = 16 bits = 16 channels)
// - "loncat2 cepat secara acak" = random jump effect (simulated with 0x0FFF)
// - "ON 2 DTK" = ON for 2 seconds
// - Duration: 165 seconds (2 minutes 45 seconds)
