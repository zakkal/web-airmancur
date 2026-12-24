#!/usr/bin/env python3
"""
Test DMX Channel 1 via Art-Net
Kirim nilai 255 (max) ke channel 1
"""

import socket
import time

# Art-Net Configuration
ARTNET_IP = "2.0.0.1"
ARTNET_PORT = 6454
UNIVERSE = 0  # Art-Net Universe 0

def create_artnet_dmx_packet(universe, dmx_data):
    """
    Create Art-Net DMX packet
    """
    packet = bytearray()
    
    # Header
    packet.extend(b'Art-Net\x00')  # 8 bytes: ID
    packet.extend([0x00, 0x50])     # 2 bytes: OpCode (0x5000 = ArtDMX, little-endian)
    packet.extend([0x00, 0x0e])     # 2 bytes: Protocol version 14
    packet.append(0x00)             # 1 byte: Sequence (0 = no sequence)
    packet.append(0x00)             # 1 byte: Physical port
    packet.append(universe & 0xFF)  # 1 byte: Universe low
    packet.append((universe >> 8) & 0xFF)  # 1 byte: Universe high
    
    # Length (high byte first)
    length = len(dmx_data)
    packet.append((length >> 8) & 0xFF)  # Length high
    packet.append(length & 0xFF)         # Length low
    
    # DMX Data
    packet.extend(dmx_data)
    
    return bytes(packet)

def send_dmx_channel(channel, value):
    """
    Send DMX value to specific channel
    
    Args:
        channel: DMX channel (1-512)
        value: DMX value (0-255)
    """
    # Create 512 channels DMX data (all zeros)
    dmx_data = [0] * 512
    
    # Set specific channel (channel 1 = index 0)
    dmx_data[channel - 1] = value
    
    # Create Art-Net packet
    packet = create_artnet_dmx_packet(UNIVERSE, dmx_data)
    
    # Send via UDP
    sock = socket.socket(socket.AF_INET, socket.SOCK_DGRAM)
    sock.sendto(packet, (ARTNET_IP, ARTNET_PORT))
    sock.close()
    
    print(f"✓ DMX Channel {channel} set to {value}")

def main():
    print("=" * 50)
    print("TEST DMX CHANNEL 1 via ART-NET")
    print("=" * 50)
    print(f"Target: {ARTNET_IP}:{ARTNET_PORT}")
    print(f"Universe: {UNIVERSE}")
    print()
    
    try:
        # Test: Nyalain channel 1 ke nilai max (255)
        print("Sending DMX Channel 1 = 255 (MAX)...")
        send_dmx_channel(1, 255)
        
        print()
        print("Channel 1 should be ON now!")
        print("Check your decoder - pump/LED channel 1 should be active!")
        print()
        
        # Keep sending for 10 seconds (Art-Net needs continuous data)
        print("Sending continuous data for 10 seconds...")
        for i in range(10):
            send_dmx_channel(1, 255)
            print(f"  {i+1}/10 seconds...", end='\r')
            time.sleep(1)
        
        print()
        print()
        print("Test complete!")
        print()
        print("To turn OFF channel 1, run:")
        print("  python test_dmx_channel1_off.py")
        
    except Exception as e:
        print(f"ERROR: {e}")
        print()
        print("Troubleshooting:")
        print("1. Check IP laptop: ipconfig (should be 2.0.0.100)")
        print("2. Check Artnet connection: ping 2.0.0.1")
        print("3. Check Artnet dial: Universe=0, Sub-Net=0")

if __name__ == "__main__":
    main()
