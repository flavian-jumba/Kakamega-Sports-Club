import Navbar from "@/components/Navbar";
import Hero from "@/components/Hero";
import FacilityCard from "@/components/FacilityCard";
import Footer from "@/components/Footer";
import { Button } from "@/components/ui/button";
import { Trophy, Users, Calendar, Star } from "lucide-react";

import golfImage from "@/assets/hero-golf.jpg";
import tennisImage from "@/assets/facility-tennis.jpg";
import poolImage from "@/assets/facility-pool.jpg";
import clubhouseImage from "@/assets/facility-clubhouse.jpg";

const Index = () => {
  const facilities = [
    {
      title: "Championship Golf Course",
      description:
        "Experience our meticulously maintained 18-hole championship course designed for players of all skill levels.",
      image: golfImage,
      features: [
        "18-hole championship course",
        "Professional caddy services",
        "Golf academy & lessons",
        "Pro shop with premium equipment",
      ],
    },
    {
      title: "Tennis Courts",
      description:
        "State-of-the-art tennis facilities featuring both indoor and outdoor courts with professional coaching available.",
      image: tennisImage,
      features: [
        "6 premium courts",
        "Indoor & outdoor options",
        "Professional coaching",
        "Tournament hosting",
      ],
    },
    {
      title: "Swimming & Fitness",
      description:
        "Olympic-sized swimming pool and fully equipped modern fitness center with personal training services.",
      image: poolImage,
      features: [
        "Olympic-sized pool",
        "Modern fitness center",
        "Personal trainers",
        "Spa & wellness center",
      ],
    },
    {
      title: "Clubhouse & Restaurant",
      description:
        "Elegant dining experiences with panoramic views, offering both casual and fine dining options.",
      image: clubhouseImage,
      features: [
        "Fine dining restaurant",
        "Private event spaces",
        "Members lounge",
        "Terrace bar with views",
      ],
    },
  ];

  const stats = [
    { icon: Trophy, value: "50+", label: "Annual Tournaments" },
    { icon: Users, value: "2,000+", label: "Active Members" },
    { icon: Calendar, value: "365", label: "Days of Excellence" },
    { icon: Star, value: "4.9", label: "Member Rating" },
  ];

  return (
    <div className="min-h-screen">
      <Navbar />
      <Hero />

      {/* Stats Section */}
      <section className="py-20 bg-white">
        <div className="container mx-auto px-6">
          <div className="grid grid-cols-2 md:grid-cols-4 gap-8">
            {stats.map((stat, index) => (
              <div
                key={index}
                className="text-center space-y-4 p-6 rounded-2xl hover:bg-muted/50 smooth-transition"
              >
                <div className="w-16 h-16 mx-auto rounded-full bg-gradient-to-br from-forest-green to-forest-green-light flex items-center justify-center">
                  <stat.icon className="text-gold" size={28} />
                </div>
                <div>
                  <h3 className="text-4xl font-serif font-bold text-forest-green">
                    {stat.value}
                  </h3>
                  <p className="text-muted-foreground mt-2">{stat.label}</p>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Facilities Section */}
      <section className="py-24 bg-gradient-to-b from-white to-muted/30">
        <div className="container mx-auto px-6">
          <div className="text-center max-w-3xl mx-auto mb-16 space-y-4">
            <span className="text-gold font-medium tracking-widest uppercase text-sm">
              World-Class Facilities
            </span>
            <h2 className="text-5xl font-serif font-bold text-forest-green">
              Discover Our Premium Amenities
            </h2>
            <p className="text-xl text-muted-foreground leading-relaxed">
              From championship golf to luxury dining, every detail is crafted for
              excellence and your ultimate enjoyment.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
            {facilities.map((facility, index) => (
              <FacilityCard key={index} {...facility} />
            ))}
          </div>

          <div className="text-center mt-12">
            <Button
              size="lg"
              className="bg-forest-green hover:bg-forest-green-light text-primary-foreground rounded-full px-8 py-6 text-lg font-semibold shadow-lg hover:shadow-xl smooth-transition"
            >
              View All Facilities
            </Button>
          </div>
        </div>
      </section>

      {/* CTA Section */}
      <section className="py-24 bg-gradient-to-br from-forest-green via-forest-green-light to-forest-green relative overflow-hidden">
        <div className="absolute inset-0 opacity-10">
          <div className="absolute inset-0" style={{
            backgroundImage: `radial-gradient(circle at 2px 2px, hsl(var(--gold)) 1px, transparent 0)`,
            backgroundSize: "40px 40px"
          }} />
        </div>
        
        <div className="container mx-auto px-6 relative z-10">
          <div className="max-w-3xl mx-auto text-center space-y-8">
            <h2 className="text-4xl md:text-5xl font-serif font-bold text-white">
              Ready to Experience Excellence?
            </h2>
            <p className="text-xl text-white/90 leading-relaxed">
              Join Kenya's most prestigious sports club and enjoy unparalleled access
              to world-class facilities, exclusive events, and a vibrant community.
            </p>
            <div className="flex flex-col sm:flex-row gap-4 justify-center pt-4">
              <Button
                size="lg"
                className="bg-gold hover:bg-gold-light text-charcoal font-semibold px-8 py-6 rounded-full text-lg shadow-2xl hover:scale-105 smooth-transition"
              >
                Explore Membership Plans
              </Button>
              <Button
                size="lg"
                variant="outline"
                className="border-2 border-white text-white hover:bg-white/10 backdrop-blur-sm px-8 py-6 rounded-full text-lg font-semibold smooth-transition"
              >
                Schedule a Tour
              </Button>
            </div>
          </div>
        </div>
      </section>

      <Footer />
    </div>
  );
};

export default Index;
