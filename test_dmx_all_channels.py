#!/usr/bin/env python3
"""
Test ALL 30 DMX Channels via Art-Net
Nyalain semua channel 1-30 satu per satu
"""

import socket
import time

ARTNET_IP = "2.0.0.1"
ARTNET_PORT = 6454
UNIVERSE = 0

def create_artnet_dmx_packet(universe, dmx_data):
    """Create Art-Net DMX packet"""
    packet = bytearray()
    packet.extend(b'Art-Net\x00')
    packet.extend([0x00, 0x50])
    packet.extend([0x00, 0x0e])
    packet.append(0x00)
    packet.append(0x00)
    packet.append(universe & 0xFF)
    packet.append((universe >> 8) & 0xFF)
    length = len(dmx_data)
    packet.append((length >> 8) & 0xFF)
    packet.append(length & 0xFF)
    packet.extend(dmx_data)
    return bytes(packet)

def send_dmx_data(dmx_data):
    """Send DMX data array"""
    packet = create_artnet_dmx_packet(UNIVERSE, dmx_data)
    sock = socket.socket(socket.AF_INET, socket.SOCK_DGRAM)
    sock.sendto(packet, (ARTNET_IP, ARTNET_PORT))
    sock.close()

def main():
    print("=" * 50)
    print("TEST ALL 30 DMX CHANNELS")
    print("=" * 50)
    print(f"Target: {ARTNET_IP}:{ARTNET_PORT}")
    print()
    print("Testing each channel for 2 seconds...")
    print()
    
    try:
        # Test each channel 1-30
        for ch in range(1, 31):
            print(f"Channel {ch:2d} ON (255)...", end='', flush=True)
            
            # Create DMX data with only this channel ON
            dmx_data = [0] * 512
            dmx_data[ch - 1] = 255
            
            # Send for 2 seconds
            for _ in range(4):  # 4 x 0.5s = 2s
                send_dmx_data(dmx_data)
                time.sleep(0.5)
            
            print(" DONE")
        
        print()
        print("=" * 50)
        print("ALL CHANNELS TESTED!")
        print("=" * 50)
        print()
        print("Did you see each pump/LED turn on one by one?")
        print("If YES: DMX control is working! ✓")
        print("If NO: Check decoder DMX address settings")
        
    except Exception as e:
        print(f"ERROR: {e}")

if __name__ == "__main__":
    main()
