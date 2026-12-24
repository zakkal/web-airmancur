#!/usr/bin/env python3
"""
Turn OFF DMX Channel 1 via Art-Net
Kirim nilai 0 ke channel 1
"""

import socket
import time

# Art-Net Configuration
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

def send_dmx_channel(channel, value):
    """Send DMX value to specific channel"""
    dmx_data = [0] * 512
    dmx_data[channel - 1] = value
    packet = create_artnet_dmx_packet(UNIVERSE, dmx_data)
    sock = socket.socket(socket.AF_INET, socket.SOCK_DGRAM)
    sock.sendto(packet, (ARTNET_IP, ARTNET_PORT))
    sock.close()
    print(f"✓ DMX Channel {channel} set to {value}")

def main():
    print("=" * 50)
    print("TURN OFF DMX CHANNEL 1")
    print("=" * 50)
    print(f"Target: {ARTNET_IP}:{ARTNET_PORT}")
    print()
    
    try:
        print("Sending DMX Channel 1 = 0 (OFF)...")
        
        # Send OFF signal for 5 seconds
        for i in range(5):
            send_dmx_channel(1, 0)
            print(f"  {i+1}/5 seconds...", end='\r')
            time.sleep(1)
        
        print()
        print()
        print("Channel 1 should be OFF now!")
        
    except Exception as e:
        print(f"ERROR: {e}")

if __name__ == "__main__":
    main()
